<?php

use Illuminate\Support\Facades\Http;

test('devuelve la lista de países cuando el API externo responde bien', function () {
    Http::fake([
        'countries.dev/*' => Http::response([
            ['name' => 'Ecuador', 'alpha2Code' => 'EC', 'region' => 'South America', 'flag' => 'x'],
        ], 200),
    ]);

    $this->getJson('/api/countries')
        ->assertOk()
        ->assertJsonPath('data.0.name', 'Ecuador');
});

test('responde 503 controlado si el API externo falla', function () {
    Http::fake([
        'countries.dev/*' => Http::response([], 500),
    ]);

    $this->getJson('/api/countries')
        ->assertStatus(503)
        ->assertJsonStructure(['message']);
});

test('responde 503 controlado si el API externo hace timeout', function () {
    Http::fake([
        'countries.dev/*' => fn () => throw new \Illuminate\Http\Client\ConnectionException('timeout'),
    ]);

    $this->getJson('/api/countries')
        ->assertStatus(503);
});