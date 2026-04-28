<?php

namespace KazemAzimi\IPPanel\Http;

class FakeHttpClient implements HttpClient
{
    /** @var array<int, array{url:string, body:string, headers:array<string>}> */
    public array $sent = [];

    /** @var array<string, HttpResponse> Map of url => canned response. */
    private array $responses = [];

    private ?HttpResponse $defaultResponse = null;

    public function fake(string $url, HttpResponse $response): self
    {
        $this->responses[$url] = $response;
        return $this;
    }

    public function fakeAny(HttpResponse $response): self
    {
        $this->defaultResponse = $response;
        return $this;
    }

    public function postJson(string $url, string $jsonBody, array $headers, int $timeoutSeconds): HttpResponse
    {
        $this->sent[] = ['url' => $url, 'body' => $jsonBody, 'headers' => $headers];

        return $this->responses[$url]
            ?? $this->defaultResponse
            ?? new HttpResponse(status: 200, body: '{}', curlErrno: null, curlError: null, primaryIp: null, elapsedMs: 0);
    }
}
