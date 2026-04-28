<?php

use KazemAzimi\IPPanel\Facades\IPPanel;
use KazemAzimi\IPPanel\Http\FakeHttpClient;
use KazemAzimi\IPPanel\Http\HttpClient;
use KazemAzimi\IPPanel\Http\HttpResponse;

beforeEach(function () {
    $this->fake = new FakeHttpClient();
    $this->app->instance(HttpClient::class, $this->fake);
    $this->app->forgetInstance(\KazemAzimi\IPPanel\IPPanel::class);
});

it('uses configured otp_pattern and default otp_variable', function () {
    $this->fake->fake('https://ippanel.com/api/select', new HttpResponse(
        status: 200, body: '{}', curlErrno: null, curlError: null, primaryIp: null, elapsedMs: 1,
    ));

    $result = IPPanel::sendOtp('09120000000', '4567');

    expect($result)->toBeTrue();
    $body = json_decode($this->fake->sent[0]['body'], true);
    expect($body['patternCode'])->toBe('PATTERN-OTP');
    expect($body['inputData'])->toBe([['onetimepassword' => '4567']]);
});

it('respects custom otp_variable from config', function () {
    config()->set('ippanel.otp_variable', 'verification-code');

    $this->fake->fakeAny(new HttpResponse(
        status: 200, body: '{}', curlErrno: null, curlError: null, primaryIp: null, elapsedMs: 1,
    ));

    IPPanel::sendOtp('09120000000', '0000');

    $body = json_decode($this->fake->sent[0]['body'], true);
    expect($body['inputData'])->toBe([['verification-code' => '0000']]);
});

it('throws when otp_pattern is missing', function () {
    config()->set('ippanel.otp_pattern', '');

    IPPanel::sendOtp('09120000000', '0000');
})->throws(RuntimeException::class, 'IPPanel configuration missing: otp_pattern');
