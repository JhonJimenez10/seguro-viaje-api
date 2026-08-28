<?php

namespace App\Services\Countries;

use App\Exceptions\CountriesApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class RestCountriesService implements CountriesApiService
{
    public function all(): array
    {
        return Cache::remember(
            'restcountries.all',
            (int) config('services.restcountries.cache_ttl'),
            fn () => $this->fetchFromApi()
        );
    }

    /**
     * @return array<int, array{name: string, code: string, region: string, flag: string}>
     */
    private function fetchFromApi(): array
    {
        try {
            $response = Http::baseUrl(config('services.restcountries.base_uri'))
                ->timeout((int) config('services.restcountries.timeout'))
                ->retry(2, 200)
                ->get('/all', [
                    'fields' => 'name,cca2,region,flags',
                ]);
        } catch (ConnectionException $e) {
            Log::warning('RestCountries: timeout o fallo de conexión', ['error' => $e->getMessage()]);
            throw CountriesApiException::timeout();
        } catch (Throwable $e) {
            Log::error('RestCountries: error inesperado', ['error' => $e->getMessage()]);
            throw CountriesApiException::unavailable();
        }

        if ($response->failed()) {
            Log::warning('RestCountries: respuesta con error', ['status' => $response->status()]);
            throw CountriesApiException::unavailable();
        }

        $data = $response->json();

        if (! is_array($data)) {
            throw CountriesApiException::unexpectedResponse();
        }

        return collect($data)
            ->map(fn (array $country) => $this->normalize($country))
            ->filter() // descarta países con datos incompletos en vez de romper toda la lista
            ->sortBy('name')
            ->values()
            ->all();
    }

    /**
     * @return array{name: string, code: string, region: string, flag: string}|null
     */
    private function normalize(array $country): ?array
    {
        $name = $country['name']['common'] ?? null;
        $code = $country['cca2'] ?? null;
        $region = $country['region'] ?? null;
        $flag = $country['flags']['svg'] ?? $country['flags']['png'] ?? null;

        if (! $name || ! $code || ! $region) {
            return null;
        }

        return [
            'name' => $name,
            'code' => $code,
            'region' => $region,
            'flag' => $flag,
        ];
    }
}