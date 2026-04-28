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
        $username = $this->requireConfig('username');
        $password = $this->requireConfig('password');
        $fromNumber = $this->requireConfig('from_number');
        $url = (string) config('ippanel.urls.pattern');
        $timeout = (int) config('ippanel.timeout', 30);

        $payload = json_encode([
            'op' => 'pattern',
            'user' => $username,
            'pass' => $password,
            'fromNum' => $fromNumber,
            'toNum' => $phone,
            'patternCode' => $patternCode,
            'inputData' => [$variables],
        ], JSON_UNESCAPED_UNICODE);

        $log = $this->log();
        $log->info('[IPPANEL:PATTERN] Sending request', [
            'mobile' => $phone, 'pattern' => $patternCode, 'url' => $url,
        ]);

        $response = $this->http->postJson($url, $payload, ['Content-Type: application/json'], $timeout);

        $log->info('[IPPANEL:PATTERN] Response received', [
            'mobile' => $phone, 'http_code' => $response->status, 'elapsed_ms' => $response->elapsedMs,
            'server_ip' => $response->primaryIp,
            'response_body' => mb_substr($response->body, 0, 500),
        ]);

        if ($response->curlErrno !== null) {
            $log->error('[IPPANEL:PATTERN] cURL error', [
                'mobile' => $phone, 'errno' => $response->curlErrno, 'error' => $response->curlError,
            ]);
            return false;
        }

        if ($response->isOk()) {
            $log->info('[IPPANEL:PATTERN] Sent successfully', ['mobile' => $phone]);
            return true;
        }

        $log->error('[IPPANEL:PATTERN] Send failed', [
            'mobile' => $phone, 'http_code' => $response->status,
            'response_body' => mb_substr($response->body, 0, 500),
        ]);

        return false;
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
