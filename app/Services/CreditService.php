<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\InsufficientCredits;
use App\Models\CreditReservation;
use App\Models\CreditTransaction;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Append-only credit ledger. Every change is a credit_transactions row; the balance is the sum of the rows.
 * Amounts are signed effects on the available balance:
 *   grant / purchase / refund / release / adjustment(+)  add credits
 *   reserve                                              holds credits for a running job (negative)
 *   spend                                                marks a confirmed reservation (amount 0, reserve already took the credits)
 *   expiry                                               removes unused plan credits at renewal (negative)
 * Buckets: plan (monthly allowance, follows the rollover rule), purchased (packs, never expire), bonus (promos, signup).
 * Reserve, confirm and release run inside a transaction with a row lock on the user so two jobs can never spend the same credits.
 */
class CreditService
{
    public const BUCKETS = ['plan', 'bonus', 'purchased'];

    private array $cache = [];

    public function __construct(private readonly SettingsService $settings) {}

    /** Spend order is an admin setting (credits.spend_order): comma separated buckets. Default uses expiring credits first. */
    public function spendOrder(): array
    {
        $order = array_values(array_intersect(explode(',', (string) $this->settings->get('credits.spend_order', 'plan,bonus,purchased')), self::BUCKETS));

        return $order ?: self::BUCKETS;
    }

    /** @return array<string,int> bucket => available credits */
    public function buckets(User|string $user): array
    {
        $id = $user instanceof User ? $user->getKey() : $user;
        $rows = CreditTransaction::query()->where('user_id', $id)->selectRaw('bucket, sum(amount) as total')->groupBy('bucket')->pluck('total', 'bucket');

        return array_map(fn ($b) => max(0, (int) ($rows[$b] ?? 0)), array_combine(self::BUCKETS, self::BUCKETS));
    }

    public function balance(User $user): int
    {
        if (! $user->exists) {
            return 0;
        }

        return $this->cache[$user->getKey()] ??= array_sum($this->buckets($user));
    }

    public function forget(User $user): void
    {
        unset($this->cache[$user->getKey()]);
    }

    public function grant(User $user, string $bucket, int $amount, string $reason, string $type = 'grant', ?Payment $payment = null, ?string $reference = null, ?string $adminId = null): CreditTransaction
    {
        abort_unless($amount > 0 && in_array($bucket, self::BUCKETS, true), 422);

        return $this->write($user, $type, $bucket, $amount, $reason, payment: $payment, reference: $reference, adminId: $adminId);
    }

    /** Signup credits, once, after email verification. */
    public function grantSignupCredits(User $user): void
    {
        $amount = (int) $this->settings->get('credits.signup_grant', 15);
        if ($amount <= 0 || $user->signup_credits_granted_at || ! $user->hasVerifiedEmail()) {
            return;
        }
        DB::transaction(function () use ($user, $amount) {
            $fresh = User::query()->lockForUpdate()->find($user->getKey());
            if ($fresh->signup_credits_granted_at) {
                return;
            }
            $this->grant($fresh, 'bonus', $amount, 'Welcome credits');
            $fresh->forceFill(['signup_credits_granted_at' => now()])->save();
        });
        $user->refresh();
    }

    /** Admin adjustment: positive adds, negative removes (never below zero in a bucket). */
    public function adjust(User $user, int $amount, string $reason, string $bucket = 'bonus', ?string $adminId = null): CreditTransaction
    {
        abort_if($amount === 0, 422);

        return DB::transaction(function () use ($user, $amount, $reason, $bucket, $adminId) {
            User::query()->lockForUpdate()->find($user->getKey());
            if ($amount < 0) {
                $have = $this->buckets($user)[$bucket] ?? 0;
                $amount = -min(abs($amount), $have);
            }

            return $this->write($user, 'adjustment', $bucket, $amount, $reason, adminId: $adminId, lock: false);
        });
    }

    /** Hold credits for a job. Throws InsufficientCredits when the balance is too low. */
    public function reserve(User $user, int $amount, ?string $reference = null): CreditReservation
    {
        abort_unless($amount > 0, 422);

        return DB::transaction(function () use ($user, $amount, $reference) {
            User::query()->lockForUpdate()->find($user->getKey());
            $buckets = $this->buckets($user);
            $available = array_sum($buckets);
            if ($available < $amount) {
                throw new InsufficientCredits($amount, $available);
            }

            $left = $amount;
            $breakdown = [];
            foreach ($this->spendOrder() as $bucket) {
                $take = min($left, $buckets[$bucket] ?? 0);
                if ($take > 0) {
                    $breakdown[$bucket] = $take;
                    $left -= $take;
                }
            }

            $res = CreditReservation::query()->create(['user_id' => $user->getKey(), 'amount' => $amount, 'breakdown' => $breakdown, 'status' => 'held', 'reference' => $reference]);
            foreach ($breakdown as $bucket => $take) {
                $this->write($user, 'reserve', $bucket, -$take, 'Reserved for a job', reservation: $res, reference: $reference, lock: false);
            }

            return $res;
        });
    }

    /** The job succeeded: the credits stay spent. */
    public function confirm(CreditReservation $res): void
    {
        DB::transaction(function () use ($res) {
            $res = CreditReservation::query()->lockForUpdate()->find($res->getKey());
            if ($res->status !== 'held') {
                return;
            }
            $user = User::query()->find($res->user_id);
            foreach ($res->breakdown as $bucket => $n) {
                $this->write($user, 'spend', $bucket, 0, "Charged {$n} credits", reservation: $res, reference: $res->reference, lock: false);
            }
            $res->update(['status' => 'confirmed']);
        });
    }

    /** The job failed or was cancelled: give the credits back to the buckets they came from. */
    public function release(CreditReservation $res, string $reason = 'Job failed, credits returned'): void
    {
        DB::transaction(function () use ($res, $reason) {
            $res = CreditReservation::query()->lockForUpdate()->find($res->getKey());
            if ($res->status !== 'held') {
                return;
            }
            $user = User::query()->find($res->user_id);
            foreach ($res->breakdown as $bucket => $n) {
                $this->write($user, 'release', $bucket, $n, $reason, reservation: $res, reference: $res->reference, lock: false);
            }
            $res->update(['status' => 'released']);
        });
    }

    /** Refund part of a confirmed charge (for example one failed scene of a video). */
    public function refund(User $user, int $amount, string $reason, string $bucket = 'bonus', ?string $reference = null): CreditTransaction
    {
        return $this->write($user, 'refund', $bucket, $amount, $reason, reference: $reference);
    }

    /** Start of a new plan period: apply the rollover rule to what is left, then grant the new allowance. */
    public function renewPlanCredits(User $user, Plan $plan, string $reason = 'Plan credits'): void
    {
        DB::transaction(function () use ($user, $plan, $reason) {
            User::query()->lockForUpdate()->find($user->getKey());
            $left = $this->buckets($user)['plan'];
            $keep = match ($plan->rollover) {
                'full' => $left,
                'partial' => (int) floor($left * ((int) ($plan->rollover_percent ?? 0)) / 100),
                default => 0,
            };
            $expire = $left - $keep;
            if ($expire > 0) {
                $this->write($user, 'expiry', 'plan', -$expire, 'Unused plan credits expired', lock: false);
            }
            if ($plan->credits_per_period > 0 && ! $plan->credits_one_time) {
                $this->write($user, 'grant', 'plan', (int) $plan->credits_per_period, $reason, lock: false);
            }
        });
    }

    /** A payment was refunded or charged back: take back the credits it granted, up to what is still unspent. */
    public function reversePurchase(Payment $payment, string $mode = 'reduce'): int
    {
        $user = User::query()->find($payment->user_id);
        $granted = (int) CreditTransaction::query()->where('payment_id', $payment->getKey())->whereIn('type', ['purchase', 'grant'])->sum('amount');
        $already = (int) CreditTransaction::query()->where('payment_id', $payment->getKey())->where('type', 'adjustment')->sum('amount');
        $toTake = $granted + $already; // $already is negative
        if ($toTake <= 0) {
            return 0;
        }

        return DB::transaction(function () use ($user, $payment, $toTake, $mode) {
            User::query()->lockForUpdate()->find($user->getKey());
            $bucket = 'purchased';
            $have = $this->buckets($user)[$bucket];
            $take = $mode === 'negative' ? $toTake : min($toTake, $have);
            if ($take > 0) {
                $this->write($user, 'adjustment', $bucket, -$take, 'Credits reversed after refund', payment: $payment, lock: false, allowNegative: $mode === 'negative');
            }

            return $take;
        });
    }

    public function ledger(User $user, int $limit = 50)
    {
        return CreditTransaction::query()->where('user_id', $user->getKey())->orderByDesc('created_at')->orderByDesc('id')->limit($limit)->get();
    }

    private function write(User $user, string $type, string $bucket, int $amount, string $reason, ?CreditReservation $reservation = null, ?Payment $payment = null, ?string $reference = null, ?string $adminId = null, bool $lock = true, bool $allowNegative = false): CreditTransaction
    {
        $run = function () use ($user, $type, $bucket, $amount, $reason, $reservation, $payment, $reference, $adminId, $lock) {
            if ($lock) {
                User::query()->lockForUpdate()->find($user->getKey());
            }
            $after = array_sum($this->buckets($user)) + $amount;

            return CreditTransaction::query()->create([
                'user_id' => $user->getKey(), 'type' => $type, 'bucket' => $bucket, 'amount' => $amount, 'balance_after' => $after,
                'reservation_id' => $reservation?->getKey(), 'payment_id' => $payment?->getKey(), 'reference' => $reference, 'reason' => $reason,
                'created_by' => $adminId, 'created_at' => Carbon::now(),
            ]);
        };

        $row = $lock ? DB::transaction($run) : $run();
        $this->forget($user);

        return $row;
    }
}
