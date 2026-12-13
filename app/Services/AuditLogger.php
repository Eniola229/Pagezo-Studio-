<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Admin;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

/** Every sensitive admin action is written here: who, what, when, from where, before and after. */
class AuditLogger
{
    private const REDACT = ['password', 'password_confirmation', 'token', 'secret', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token', 'api_key', 'key'];

    public function log(string $action, ?Model $subject = null, array $old = [], array $new = []): AuditLog
    {
        $actor = Auth::guard('admin')->user() ?? Auth::guard('web')->user();
        $type = $actor instanceof Admin ? 'admin' : ($actor instanceof User ? 'user' : 'system');

        return AuditLog::query()->create([
            'actor_type' => $type,
            'actor_id' => $actor?->getKey(),
            'actor_label' => $actor ? ($actor->name.' <'.$actor->email.'>') : 'system',
            'action' => $action,
            'subject_type' => $subject ? class_basename($subject) : null,
            'subject_id' => $subject?->getKey(),
            'old_values' => $old ? $this->redact($old) : null,
            'new_values' => $new ? $this->redact($new) : null,
            'ip' => request()?->ip(),
            'user_agent' => mb_substr((string) request()?->userAgent(), 0, 255),
        ]);
    }

    /** Log a model change using its dirty attributes. Call after save() with getChanges() and getOriginal() snapshots. */
    public function logChange(string $action, Model $model, array $original): void
    {
        $changes = $model->getChanges();
        unset($changes['updated_at']);
        $old = array_intersect_key($original, $changes);
        $this->log($action, $model, $old, $changes);
    }

    private function redact(array $values): array
    {
        foreach ($values as $k => $v) {
            if (in_array(strtolower((string) $k), self::REDACT, true)) {
                $values[$k] = '[redacted]';
            } elseif (is_array($v)) {
                $values[$k] = $this->redact($v);
            }
        }

        return $values;
    }
}
