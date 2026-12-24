<?php

namespace App\Services\Shared;

use App\Exceptions\MlServiceException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class MlServiceClient
{
    /**
     * @return array<string, mixed>
     */
    public function health(): array
    {
        return $this->requestJson('GET', '/api/v1/health');
    }

    /**
     * Explore indicative suitability score for a clicked Jabodetabek map point (PRD v0.7 FR-32).
     *
     * @return array<string, mixed>
     */
    public function explorePoint(
        float $lat,
        float $lng,
        string $concept = 'takeaway',
        int $maxAlternatives = 3,
        int $alternativeRadiusM = 2000,
    ): array {
        return $this->requestJson('POST', '/api/v1/explore-point', [
            'lat' => $lat,
            'lng' => $lng,
            'concept' => $concept,
            'max_alternatives' => $maxAlternatives,
            'alternative_radius_m' => $alternativeRadiusM,
        ]);
    }

    /**
     * Fetch the curated 42-zone Jabodetabek ranking from the production ML catalog.
     *
     * @return array<string, mixed>
     */
    public function zones(
        string $concept = 'takeaway',
        ?string $city = null,
        ?string $tier = null,
        int $limit = 42,
    ): array {
        $query = array_filter([
            'concept' => $concept,
            'city' => $city,
            'tier' => $tier,
            'limit' => $limit,
        ], static fn (mixed $value): bool => $value !== null && $value !== '');

        return $this->rememberGet('/api/v1/zones', $query);
    }

    /**
     * Fetch lightweight H3 res-8 grid cells for interactive map heatmap rendering.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function mapGrid(string $concept = 'takeaway', array $filters = []): array
    {
        $allowed = ['city', 'min_score', 'south', 'north', 'west', 'east'];
        $query = ['concept' => $concept];

        foreach ($allowed as $key) {
            if (array_key_exists($key, $filters) && $filters[$key] !== null && $filters[$key] !== '') {
                $query[$key] = $filters[$key];
            }
        }

        return $this->rememberGet('/api/v1/map-grid', $query);
    }

    /**
     * Request Admin shortlist ranking from the ML service (FR-04 internal draft).
     *
     * @param  array<string, mixed>  $brief
     * @param  array<int, array<string, mixed>>  $candidates
     * @return array<string, mixed>
     */
    public function recommendAreas(array $brief, array $candidates = [], ?int $topK = null): array
    {
        $payload = [
            'brief' => $brief,
            'candidates' => $candidates,
        ];

        if ($topK !== null) {
            $payload['top_k'] = $topK;
        }

        return $this->requestJson('POST', '/api/v1/recommend-areas', $payload);
    }

    /**
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     */
    private function rememberGet(string $path, array $query): array
    {
        $ttl = (int) config('services.ml.cache_ttl_seconds', 300);

        if ($ttl <= 0) {
            return $this->requestJson('GET', $path, $query);
        }

        ksort($query);
        $cacheKey = 'lokasiq:ml:'.sha1($path.'?'.http_build_query($query));

        /** @var array<string, mixed> */
        return Cache::remember(
            $cacheKey,
            $ttl,
            fn (): array => $this->requestJson('GET', $path, $query),
        );
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function requestJson(string $method, string $path, array $data = []): array
    {
        try {
            $response = match (strtoupper($method)) {
                'GET' => $this->http()->get($path, $data),
                'POST' => $this->http()->post($path, $data),
                default => throw new MlServiceException("Metode HTTP ML tidak didukung: {$method}", 500, 'ML_INVALID_METHOD'),
            };
        } catch (ConnectionException $exception) {
            throw new MlServiceException(
                message: 'Layanan rekomendasi ML sedang tidak dapat dijangkau. Coba beberapa saat lagi.',
                statusCode: 503,
                errorCode: 'ML_SERVICE_UNAVAILABLE',
                previous: $exception,
            );
        }

        return $this->decodeResponse($response);
    }

    /**
     * @return array<string, mixed>
     */
    private function decodeResponse(Response $response): array
    {
        $json = $response->json();

        if ($response->successful() && is_array($json)) {
            return $json;
        }

        if ($response->status() === 422 && is_array($json)) {
            $errorCode = (string) ($json['error_code'] ?? 'ML_VALIDATION_ERROR');
            $message = (string) ($json['message'] ?? 'Input eksplorasi lokasi tidak valid.');

            throw new MlServiceException(
                message: $message,
                statusCode: 422,
                errorCode: $errorCode,
                payload: $json,
            );
        }

        $upstreamMessage = is_array($json) && isset($json['message'])
            ? (string) $json['message']
            : 'Layanan rekomendasi ML mengalami gangguan sementara.';

        throw new MlServiceException(
            message: $upstreamMessage,
            statusCode: 503,
            errorCode: 'ML_SERVICE_ERROR',
        );
    }

    private function http(): PendingRequest
    {
        return Http::baseUrl((string) config('services.ml.url', 'http://127.0.0.1:8001'))
            ->acceptJson()
            ->asJson()
            ->connectTimeout((float) config('services.ml.connect_timeout', 2.0))
            ->timeout((float) config('services.ml.timeout', 5.0));
    }
}
