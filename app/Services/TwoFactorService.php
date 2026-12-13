<?php

declare(strict_types=1);

namespace App\Services;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;

/** TOTP two-factor authentication shared by users (optional) and admins (required). */
class TwoFactorService
{
    private Google2FA $engine;

    public function __construct()
    {
        $this->engine = new Google2FA;
    }

    public function newSecret(): string
    {
        return $this->engine->generateSecretKey(32);
    }

    public function qrSvg(string $holder, string $secret): string
    {
        $url = $this->engine->getQRCodeUrl((string) brand()->name(), $holder, $secret);
        $writer = new Writer(new ImageRenderer(new RendererStyle(200, 1), new SvgImageBackEnd));

        return $writer->writeString($url);
    }

    public function verify(string $secret, string $code): bool
    {
        $code = preg_replace('/\s+/', '', $code) ?? '';

        return preg_match('/^\d{6}$/', $code) === 1 && (bool) $this->engine->verifyKey($secret, $code, 1);
    }

    /** @return list<string> plain recovery codes, shown once; only hashes are stored. */
    public function issueRecoveryCodes(Model $model): array
    {
        $plain = [];
        $hashes = [];
        for ($i = 0; $i < 8; $i++) {
            $code = Str::lower(Str::random(5).'-'.Str::random(5));
            $plain[] = $code;
            $hashes[] = Hash::make($code);
        }
        $model->forceFill(['two_factor_recovery_codes' => $hashes])->save();

        return $plain;
    }

    /** Consume a recovery code if it matches. */
    public function useRecoveryCode(Model $model, string $code): bool
    {
        $code = Str::lower(trim($code));
        $hashes = $model->two_factor_recovery_codes ?? [];

        foreach ($hashes as $i => $hash) {
            if (Hash::check($code, $hash)) {
                unset($hashes[$i]);
                $model->forceFill(['two_factor_recovery_codes' => array_values($hashes)])->save();

                return true;
            }
        }

        return false;
    }
}
