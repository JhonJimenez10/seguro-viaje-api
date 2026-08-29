<?php

namespace App\Services\Countries;

use App\Exceptions\CountriesApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class CountriesDevService implements CountriesApiService
{
    public function all(): array
    {
        return Cache::remember(
            'countries.all',
            (int) config('services.countries_api.cache_ttl'),
            fn () => $this->fetchFromApi()
        );
    }

    /**
     * @return array<int, array{name: string, code: string, region: string, flag: string}>
     */
    private function fetchFromApi(): array
    {
        try {
            $response = Http::baseUrl(config('services.countries_api.base_uri'))
                ->timeout((int) config('services.countries_api.timeout'))
                ->retry(2, 200)
                ->get('/countries', [
                    'fields' => 'name,alpha2Code,region,subregion,flag',
                    'sort' => 'name',
                    'limit' => 300,
                ]);
        } catch (ConnectionException $e) {
            Log::warning('Countries API: timeout o fallo de conexión', ['error' => $e->getMessage()]);
            throw CountriesApiException::timeout();
        } catch (Throwable $e) {
            Log::error('Countries API: error inesperado', ['error' => $e->getMessage()]);
            throw CountriesApiException::unavailable();
        }

        if ($response->failed()) {
            Log::warning('Countries API: respuesta con error', [
                'status' => $response->status(),
                'body' => str($response->body())->limit(500)->toString(),
            ]);
            throw CountriesApiException::unavailable();
        }

        $data = $response->json();

        if (! is_array($data) || $data === []) {
            Log::warning('Countries API: respuesta vacía o con forma inesperada', [
                'body' => str($response->body())->limit(500)->toString(),
            ]);
            throw CountriesApiException::unexpectedResponse();
        }

        return collect($data)
            ->filter(fn ($country) => is_array($country))
            ->map(fn (array $country) => $this->normalize($country))
            ->filter()
            ->sortBy('name')
            ->values()
            ->all();
    }

    /**
     * @return array{name: string, code: string, region: string, flag: string}|null
     */
    private function normalize(array $country): ?array
    {
        $name = $country['name'] ?? null;
        $code = $country['alpha2Code'] ?? null;
        $region = $country['region'] ?? null;
        $subregion = $country['subregion'] ?? null;
        $flag = $country['flag'] ?? null;

        if (! $name || ! $code || ! $region) {
            return null;
        }

        return [
            'name' => $name,
            'code' => $code,
            'region' => $this->resolveRegion($region, $subregion),
            'flag' => $flag,
        ];
    }
    private function resolveRegion(string $region, ?string $subregion): string
    {
        if ($region !== 'Americas') {
            return $region;
        }

        return $subregion === 'South America' ? 'South America' : 'North America';
    }
}