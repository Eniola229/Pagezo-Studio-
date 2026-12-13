<?php

declare(strict_types=1);

namespace App\Services\Tracking\Drivers;

use Illuminate\Support\Collection;

interface Driver
{
    public function configured(): bool;

    /**
     * Send a batch of TrackingEvent rows. Return per row id: ['ok' => bool, 'retry' => bool, 'response' => mixed].
     *
     * @param  Collection<int,\App\Models\TrackingEvent>  $rows
     * @return array<string,array{ok:bool,retry:bool,response:mixed}>
     */
    public function send(Collection $rows, bool $test = false): array;
}
