<?php

namespace KazemAzimi\IPPanel\Http;

final readonly class HttpResponse
{
    public function __construct(
        public int $status,        // 0 means cURL error, otherwise HTTP code
        public string $body,
        public ?int $curlErrno,
        public ?string $curlError,
        public ?string $primaryIp,
        public int $elapsedMs,
    ) {}

    public function isOk(): bool
    {
        return $this->curlErrno === null && $this->status >= 200 && $this->status < 300;
    }

    public function json(): ?array
    {
        $decoded = json_decode($this->body, true);
        return is_array($decoded) ? $decoded : null;
    }
}
