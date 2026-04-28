<?php

namespace KazemAzimi\IPPanel\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static bool sendOtp(string $phone, string $code)
 * @method static bool sendText(string $phone, string $text)
 * @method static bool sendPattern(string $phone, string $patternCode, array $variables)
 * @method static string name()
 */
class IPPanel extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \KazemAzimi\IPPanel\IPPanel::class;
    }
}
