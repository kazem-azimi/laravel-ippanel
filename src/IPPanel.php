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
        $patternCode = $this->requireConfig('otp_pattern');
        $variableName = (string) config('ippanel.otp_variable', 'onetimepassword');

        return $this->sendPattern(
            phone: $phone,
            patternCode: $patternCode,
            variables: [$variableName => $code],
        );
    }

    public function sendText(string $phone, string $text): bool
    {
        $apiKey = $this->requireConfig('api_key');
        $fromNumber = $this->requireConfig('from_number');
        $url = (string) config('ippanel.urls.edge');
        $timeout = (int) config('ippanel.timeout', 30);

        $payload = json_encode([
            'sending_type' => 'webservice',
            'from_number' => $fromNumber,
            'message' => $text,
            'params' => ['recipients' => [$phone]],
        ], JSON_UNESCAPED_UNICODE);

        $log = $this->log();
        $log->info('[IPPANEL:EDGE] Sending request', ['mobile' => $phone, 'url' => $url, 'from' => $fromNumber]);

        $response = $this->http->postJson(
            $url,
            $payload,
            ['Content-Type: application/json', 'Authorization: ' . $apiKey],
            $timeout,
        );

        $log->info('[IPPANEL:EDGE] Response received', [
            'mobile' => $phone, 'http_code' => $response->status, 'elapsed_ms' => $response->elapsedMs,
            'server_ip' => $response->primaryIp,
            'response_body' => mb_substr($response->body, 0, 500),
        ]);

        if ($response->curlErrno !== null) {
            $log->error('[IPPANEL:EDGE] cURL error', [
                'mobile' => $phone, 'errno' => $response->curlErrno, 'error' => $response->curlError,
            ]);
            return false;
        }

        $decoded = $response->json();
        if ($response->isOk() && is_array($decoded) && ($decoded['meta']['status'] ?? false) === true) {
            $log->info('[IPPANEL:EDGE] Sent successfully', ['mobile' => $phone]);
            return true;
        }

        $errorMsg = $decoded['meta']['message'] ?? 'unknown error';
        $log->error('[IPPANEL:EDGE] Send failed', [
            'mobile' => $phone, 'http_code' => $response->status, 'error' => $errorMsg,
            'response_body' => mb_substr($response->body, 0, 500),
        ]);

        return false;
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
