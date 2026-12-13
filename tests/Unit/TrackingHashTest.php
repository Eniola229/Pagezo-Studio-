<?php

use App\Services\SettingsService;
use App\Services\Tracking\TrackingManager;

it('hashes emails trimmed and lowercased, and phones as digits only', function () {
    $t = new TrackingManager(Mockery::mock(SettingsService::class));
    expect($t->hash('  Ada@Example.COM '))->toBe(hash('sha256', 'ada@example.com'));
    expect($t->hash('+234 801-234 5678', true))->toBe(hash('sha256', '2348012345678'));
    expect($t->hash(''))->toBeNull();
});
