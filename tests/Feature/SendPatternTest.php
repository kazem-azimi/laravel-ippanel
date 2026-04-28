<?php

use KazemAzimi\IPPanel\Facades\IPPanel;
use KazemAzimi\IPPanel\Http\FakeHttpClient;
use KazemAzimi\IPPanel\Http\HttpClient;
use KazemAzimi\IPPanel\Http\HttpResponse;

beforeEach(function () {
    $this->fake = new FakeHttpClient();
    $this->app->instance(HttpClient::class, $this->fake);
    // Re-bind IPPanel singleton with the fake client
    $this->app->forgetInstance(\KazemAzimi\IPPanel\IPPanel::class);
});

it('sends pattern payload to legacy ippanel.com/api/select with op=pattern', function () {
    $this->fake->fake('https://ippanel.com/api/select', new HttpResponse(
        status: 200, body: '{"ok":true}', curlErrno: null, curlError: null, primaryIp: '1.1.1.1', elapsedMs: 5,
    ));

    $result = IPPanel::sendPattern('09120000000', 'PATTERN-X', ['code' => '4567', 'name' => 'Ali']);

    expect($result)->toBeTrue();
    expect($this->fake->sent)->toHaveCount(1);

    $sent = $this->fake->sent[0];
    expect($sent['url'])->toBe('https://ippanel.com/api/select');

    $body = json_decode($sent['body'], true);
    expect($body['op'])->toBe('pattern');
    expect($body['user'])->toBe('test-user');
    expect($body['pass'])->toBe('test-pass');
    expect($body['fromNum'])->toBe('+98000000000');
    expect($body['toNum'])->toBe('09120000000');
    expect($body['patternCode'])->toBe('PATTERN-X');
    expect($body['inputData'])->toBe([['code' => '4567', 'name' => 'Ali']]);
});

it('returns false on HTTP 5xx', function () {
    $this->fake->fakeAny(new HttpResponse(
        status: 503, body: 'oops', curlErrno: null, curlError: null, primaryIp: null, elapsedMs: 5,
    ));

    expect(IPPanel::sendPattern('09120000000', 'X', []))->toBeFalse();
});

it('returns false on cURL error', function () {
    $this->fake->fakeAny(new HttpResponse(
        status: 0, body: '', curlErrno: 6, curlError: 'CURLE_COULDNT_RESOLVE_HOST', primaryIp: null, elapsedMs: 1,
    ));

    expect(IPPanel::sendPattern('09120000000', 'X', []))->toBeFalse();
});

it('throws when username is missing', function () {
    config()->set('ippanel.username', '');

    IPPanel::sendPattern('09120000000', 'X', []);
})->throws(RuntimeException::class, 'IPPanel configuration missing: username');

it('throws when password is missing', function () {
    config()->set('ippanel.password', null);

    IPPanel::sendPattern('09120000000', 'X', []);
})->throws(RuntimeException::class, 'IPPanel configuration missing: password');
