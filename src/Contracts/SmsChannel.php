<?php

namespace KazemAzimi\IPPanel\Contracts;

interface SmsChannel
{
    /**
     * Send an OTP code using the configured default pattern.
     * Returns true on HTTP 2xx, false otherwise. Must not throw on send failure.
     */
    public function sendOtp(string $phone, string $code): bool;

    /**
     * Send a free-text SMS via the edge webservice API.
     * Returns true on HTTP 2xx + meta.status === true, false otherwise.
     */
    public function sendText(string $phone, string $text): bool;

    /**
     * Send any pattern with arbitrary named variables.
     */
    public function sendPattern(string $phone, string $patternCode, array $variables): bool;

    /**
     * Channel identifier used for logs/audit.
     */
    public function name(): string;
}
