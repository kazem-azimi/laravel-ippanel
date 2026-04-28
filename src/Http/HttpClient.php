<?php

namespace KazemAzimi\IPPanel\Http;

interface HttpClient
{
    /**
     * POST $jsonBody to $url with $headers. Must not throw on cURL/network errors;
     * convey errors via HttpResponse::$curlErrno / curlError.
     */
    public function postJson(string $url, string $jsonBody, array $headers, int $timeoutSeconds): HttpResponse;
}
