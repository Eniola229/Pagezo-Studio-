<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function marketing(string $path = '/'): string
    {
        return 'http://pagezo.test'.$path;
    }

    protected function app(string $path = '/'): string
    {
        return 'http://app.pagezo.test'.$path;
    }

    protected function admin(string $path = '/'): string
    {
        return 'http://admin.pagezo.test'.$path;
    }
}
