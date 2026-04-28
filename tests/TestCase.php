<?php

namespace KazemAzimi\IPPanel\Tests;

use KazemAzimi\IPPanel\IPPanelServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [IPPanelServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('ippanel.api_key', 'test-api-key');
        $app['config']->set('ippanel.username', 'test-user');
        $app['config']->set('ippanel.password', 'test-pass');
        $app['config']->set('ippanel.from_number', '+98000000000');
        $app['config']->set('ippanel.otp_pattern', 'PATTERN-OTP');
        $app['config']->set('ippanel.otp_variable', 'onetimepassword');
        $app['config']->set('ippanel.urls.pattern', 'https://ippanel.com/api/select');
        $app['config']->set('ippanel.urls.edge',    'https://edge.ippanel.com/v1/api/send');
        $app['config']->set('ippanel.timeout', 30);
        $app['config']->set('ippanel.log_channel', null);
    }
}
