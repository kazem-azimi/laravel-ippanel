<?php

namespace KazemAzimi\IPPanel\Http;

use RuntimeException;

class CurlHttpClient implements HttpClient
{
    public function postJson(string $url, string $jsonBody, array $headers, int $timeoutSeconds): HttpResponse
    {
        if (! function_exists('curl_init')) {
            throw new RuntimeException('PHP cURL extension is not loaded.');
        }

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $jsonBody,
            CURLOPT_TIMEOUT => $timeoutSeconds,
            CURLOPT_HTTPHEADER => $headers,
        ]);

        $start = microtime(true);
        $body = curl_exec($curl);
        $elapsedMs = (int) round((microtime(true) - $start) * 1000);

        $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $errno = curl_errno($curl) ?: null;
        $error = $errno ? curl_error($curl) : null;
        $primaryIp = curl_getinfo($curl, CURLINFO_PRIMARY_IP) ?: null;
        curl_close($curl);

        return new HttpResponse(
            status: $errno ? 0 : $status,
            body: is_string($body) ? $body : '',
            curlErrno: $errno,
            curlError: $error,
            primaryIp: $primaryIp,
            elapsedMs: $elapsedMs,
        );
    }
}
