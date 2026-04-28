<?php

namespace KazemAzimi\IPPanel;

use Illuminate\Support\Facades\Log;
use KazemAzimi\IPPanel\Contracts\SmsChannel;
use KazemAzimi\IPPanel\Http\HttpClient;
use Psr\Log\LoggerInterface;
use RuntimeException;

class IPPanel implements SmsChannel
{
    public function __construct(private readonly HttpClient $http) {}

    public function name(): string
    {
        return 'ippanel';
    }

    public function sendOtp(string $phone, string $code): bool
    {
        throw new RuntimeException('IPPanel::sendOtp() not yet implemented (Task 2.8).');
    }

    public function sendText(string $phone, string $text): bool
    {
        throw new RuntimeException('IPPanel::sendText() not yet implemented (Task 2.7).');
    }

    public function sendPattern(string $phone, string $patternCode, array $variables): bool
    {
        throw new RuntimeException('IPPanel::sendPattern() not yet implemented (Task 2.6).');
    }

    private function log(): LoggerInterface
    {
        $channel = config('ippanel.log_channel');
        return $channel ? Log::channel($channel) : Log::getFacadeRoot();
    }

    private function requireConfig(string $key): string
    {
        $value = config("ippanel.{$key}");
        if (empty($value)) {
            throw new RuntimeException("IPPanel configuration missing: {$key}");
        }
        return (string) $value;
    }
}
