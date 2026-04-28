<?php

use KazemAzimi\IPPanel\Http\FakeHttpClient;
use KazemAzimi\IPPanel\Http\HttpResponse;

it('records sent requests', function () {
    $fake = new FakeHttpClient();
    $fake->postJson('https://example.test/a', '{"x":1}', ['H: 1'], 30);

    expect($fake->sent)->toHaveCount(1);
    expect($fake->sent[0]['url'])->toBe('https://example.test/a');
    expect($fake->sent[0]['body'])->toBe('{"x":1}');
    expect($fake->sent[0]['headers'])->toBe(['H: 1']);
});

it('returns canned response for matched url', function () {
    $fake = new FakeHttpClient();
    $fake->fake('https://example.test/a', new HttpResponse(
        status: 200, body: '{"ok":true}', curlErrno: null, curlError: null, primaryIp: '1.1.1.1', elapsedMs: 12,
    ));

    $res = $fake->postJson('https://example.test/a', '{}', [], 30);

    expect($res->status)->toBe(200);
    expect($res->json())->toBe(['ok' => true]);
    expect($res->isOk())->toBeTrue();
});

it('returns default response when no url match', function () {
    $fake = new FakeHttpClient();
    $fake->fakeAny(new HttpResponse(
        status: 500, body: 'oops', curlErrno: null, curlError: null, primaryIp: null, elapsedMs: 5,
    ));

    $res = $fake->postJson('https://anything.test', '{}', [], 30);

    expect($res->status)->toBe(500);
    expect($res->isOk())->toBeFalse();
});
