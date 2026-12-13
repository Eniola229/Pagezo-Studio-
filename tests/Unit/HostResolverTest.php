<?php

use App\Services\HostResolver;

it('identifies admin, app and marketing hosts from config', function () {
    config(['pagezo.admin_host' => 'admin.pagezo.test', 'pagezo.app_host' => 'app.pagezo.test', 'pagezo.domains' => ['pagezo.test']]);
    $r = new HostResolver();
    expect($r->kinds('admin.pagezo.test'))->toBe(['admin'])
        ->and($r->kinds('app.pagezo.test'))->toContain('app')
        ->and($r->kinds('www.pagezo.test'))->toContain('marketing');
});
