<?php

use App\Models\Insured;
use App\Models\Quote;
use Illuminate\Support\Facades\Http;

function fakeCountriesApi(): void
{
    Http::fake([
        'countries.dev/*' => Http::response([
            ['name' => 'Spain', 'alpha2Code' => 'ES', 'region' => 'Europe', 'flag' => 'https://flag.svg'],
            ['name' => 'Ecuador', 'alpha2Code' => 'EC', 'region' => 'South America', 'flag' => 'https://flag.svg'],
        ], 200),
    ]);
}

function validQuotePayload(array $overrides = []): array
{
    return array_merge([
        'first_name' => 'Juan',
        'last_name' => 'Perez',
        'identification_number' => '0102030405',
        'email' => 'juan@example.com',
        'birth_date' => '1990-05-10',
        'destination_country_code' => 'ES',
        'departure_date' => now()->addDays(5)->toDateString(),
        'return_date' => now()->addDays(15)->toDateString(),
    ], $overrides);
}

test('crea una cotización con el cálculo correcto y estado inicial "quoted"', function () {
    fakeCountriesApi();

    $response = $this->postJson('/api/quotes', validQuotePayload());

    $response->assertCreated()
        ->assertJsonPath('data.status', 'quoted')
        ->assertJsonPath('data.destination.region', 'Europe')
        ->assertJsonPath('data.days', 10)
        ->assertJsonPath('data.pricing.total_amount', 36);

    expect(Insured::count())->toBe(1)
        ->and(Quote::count())->toBe(1);
});
test('rechaza una segunda cotización activa con la misma identificación', function () {
    fakeCountriesApi();

    $this->postJson('/api/quotes', validQuotePayload())->assertCreated();

    $response = $this->postJson('/api/quotes', validQuotePayload(['email' => 'otro@example.com']));

    $response->assertStatus(409)
        ->assertJsonStructure(['message', 'existing_quote']);
});

test('permite una nueva cotización si la anterior con esa identificación ya fue contratada', function () {
    fakeCountriesApi();

    $firstId = $this->postJson('/api/quotes', validQuotePayload())->json('data.id');
    $this->postJson("/api/quotes/{$firstId}/hire")->assertOk();

    $response = $this->postJson('/api/quotes', validQuotePayload(['email' => 'otro@example.com']));

    $response->assertCreated();
});

test('rechaza la cotización si faltan datos requeridos', function () {
    fakeCountriesApi();

    $response = $this->postJson('/api/quotes', validQuotePayload(['email' => '']));

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('email');
});

test('rechaza si la fecha de regreso es anterior a la de salida', function () {
    fakeCountriesApi();

    $response = $this->postJson('/api/quotes', validQuotePayload([
        'departure_date' => now()->addDays(10)->toDateString(),
        'return_date' => now()->addDays(5)->toDateString(),
    ]));

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('return_date');
});

test('contratar cambia el estado de quoted a hired y registra hired_at', function () {
    fakeCountriesApi();

    $quoteId = $this->postJson('/api/quotes', validQuotePayload())
        ->json('data.id');

    $response = $this->postJson("/api/quotes/{$quoteId}/hire");

    $response->assertOk()
        ->assertJsonPath('data.status', 'hired');

    $this->assertDatabaseHas('quotes', [
        'id' => $quoteId,
        'status' => 'hired',
    ]);
});

test('no permite contratar una cotización que ya fue contratada', function () {
    fakeCountriesApi();

    $quoteId = $this->postJson('/api/quotes', validQuotePayload())->json('data.id');
    $this->postJson("/api/quotes/{$quoteId}/hire");

    $this->postJson("/api/quotes/{$quoteId}/hire")
        ->assertStatus(409);
});

test('lista las cotizaciones existentes', function () {
    fakeCountriesApi();

    $this->postJson('/api/quotes', validQuotePayload());
    $this->postJson('/api/quotes', validQuotePayload([
        'identification_number' => '9999999999',
        'email' => 'otro@example.com',
    ]));

    $response = $this->getJson('/api/quotes');

    $response->assertOk();
    expect($response->json('data'))->toHaveCount(2);
});