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

it('sends webservice payload to edge.ippanel.com with Authorization header', function () {
    $this->fake->fake('https://edge.ippanel.com/v1/api/send', new HttpResponse(
        status: 200, body: '{"meta":{"status":true,"message":"ok"}}', curlErrno: null, curlError: null, primaryIp: '2.2.2.2', elapsedMs: 7,
    ));

    $result = IPPanel::sendText('09120000000', 'سفارش شما ارسال شد');

    expect($result)->toBeTrue();

    $sent = $this->fake->sent[0];
    expect($sent['url'])->toBe('https://edge.ippanel.com/v1/api/send');
    expect($sent['headers'])->toContain('Authorization: test-api-key');
    expect($sent['headers'])->toContain('Content-Type: application/json');

    $body = json_decode($sent['body'], true);
    expect($body['sending_type'])->toBe('webservice');
    expect($body['from_number'])->toBe('+98000000000');
    expect($body['message'])->toBe('سفارش شما ارسال شد');
    expect($body['params']['recipients'])->toBe(['09120000000']);
});

it('returns false when meta.status is not true', function () {
    $this->fake->fakeAny(new HttpResponse(
        status: 200, body: '{"meta":{"status":false,"message":"insufficient credit"}}', curlErrno: null, curlError: null, primaryIp: null, elapsedMs: 3,
    ));

    expect(IPPanel::sendText('09120000000', 'hi'))->toBeFalse();
});

it('returns false on cURL error', function () {
    $this->fake->fakeAny(new HttpResponse(
        status: 0, body: '', curlErrno: 28, curlError: 'CURLE_OPERATION_TIMEDOUT', primaryIp: null, elapsedMs: 30000,
    ));

    expect(IPPanel::sendText('09120000000', 'hi'))->toBeFalse();
});

it('returns false on non-2xx status', function () {
    $this->fake->fakeAny(new HttpResponse(
        status: 401, body: '{"meta":{"status":false}}', curlErrno: null, curlError: null, primaryIp: null, elapsedMs: 4,
    ));

    expect(IPPanel::sendText('09120000000', 'hi'))->toBeFalse();
});

it('throws when api_key is missing', function () {
    config()->set('ippanel.api_key', '');

    IPPanel::sendText('09120000000', 'hi');
})->throws(RuntimeException::class, 'IPPanel configuration missing: api_key');
