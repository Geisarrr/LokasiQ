<?php

namespace App\Services\Shared;

use InvalidArgumentException;

/**
 * Spatial helper for FR-09 (500 m & 1 km radii) and curated area boundary checks.
 *
 * Coordinates follow WGS84 (SRID 4326). GeoJSON coordinates use [longitude, latitude]
 * while PHP method signatures take ($latitude, $longitude) explicitly to avoid swapped axes.
 */
class SpatialService
{
    public const int PRIMARY_RADIUS_METERS = 500;

    public const int SECONDARY_RADIUS_METERS = 1000;

    private const float EARTH_RADIUS_METERS = 6371008.8;

    /**
     * Geodesic Haversine distance in meters between two WGS84 points.
     */
    public function distanceMeters(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $this->assertValidCoordinates($lat1, $lng1);
        $this->assertValidCoordinates($lat2, $lng2);

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $radLat1 = deg2rad($lat1);
        $radLat2 = deg2rad($lat2);

        $a = sin($dLat / 2) ** 2
            + cos($radLat1) * cos($radLat2) * (sin($dLng / 2) ** 2);
        $c = 2 * atan2(sqrt($a), sqrt(max(0.0, 1.0 - $a)));

        return round(self::EARTH_RADIUS_METERS * $c, 2);
    }

    /**
     * Evaluate POI candidates within a given radius (500 m or 1 km) with explicit
     * data-limitation handling when no POI dataset is available (FR-09 & AC-05).
     *
     * @param  array<int, array{id?: string|int, name: string, category?: string, latitude: float|int, longitude: float|int}>  $points
     * @return array{
     *     radius_meters: int,
     *     method: string,
     *     srid: int,
     *     total_mapped_objects: int,
     *     data_sufficient: bool,
     *     warning: string|null,
     *     items: array<int, array<string, mixed>>
     * }
     */
    public function evaluateRadius(
        float $originLat,
        float $originLng,
        array $points,
        int $radiusMeters = self::PRIMARY_RADIUS_METERS,
    ): array {
        $this->assertValidCoordinates($originLat, $originLng);

        if ($radiusMeters <= 0) {
            throw new InvalidArgumentException('Radius penilaian harus bernilai positif (meter).');
        }

        $matched = [];

        foreach ($points as $point) {
            $distance = $this->distanceMeters(
                $originLat,
                $originLng,
                (float) $point['latitude'],
                (float) $point['longitude'],
            );

            if ($distance <= $radiusMeters) {
                $matched[] = [
                    ...$point,
                    'distance_meters' => $distance,
                ];
            }
        }

        usort($matched, fn (array $a, array $b): int => $a['distance_meters'] <=> $b['distance_meters']);

        $count = count($matched);

        return [
            'radius_meters' => $radiusMeters,
            'method' => 'haversine_geodesic_meters',
            'srid' => 4326,
            'total_mapped_objects' => $count,
            'data_sufficient' => $count > 0,
            'warning' => $count === 0
                ? 'Data POI terpetakan pada radius ini kosong atau belum memadai; tidak disimpulkan bebas pesaing dan memerlukan verifikasi lapangan.'
                : null,
            'items' => $matched,
        ];
    }

    /**
     * Evaluate both standard radii (500 m & 1 km) required by FR-09.
     *
     * @param  array<int, array{id?: string|int, name: string, category?: string, latitude: float|int, longitude: float|int}>  $points
     * @return array{primary_radius_meters: int, radii: array<int, array<string, mixed>>}
     */
    public function evaluateStandardRadii(
        float $originLat,
        float $originLng,
        array $points,
        int $primaryRadiusMeters = self::PRIMARY_RADIUS_METERS,
    ): array {
        if (! in_array($primaryRadiusMeters, [self::PRIMARY_RADIUS_METERS, self::SECONDARY_RADIUS_METERS], true)) {
            throw new InvalidArgumentException('Radius penilaian utama harus 500 m atau 1000 m.');
        }

        return [
            'primary_radius_meters' => $primaryRadiusMeters,
            'radii' => [
                self::PRIMARY_RADIUS_METERS => $this->evaluateRadius($originLat, $originLng, $points, self::PRIMARY_RADIUS_METERS),
                self::SECONDARY_RADIUS_METERS => $this->evaluateRadius($originLat, $originLng, $points, self::SECONDARY_RADIUS_METERS),
            ],
        ];
    }

    /**
     * Check whether a (latitude, longitude) coordinate sits inside a GeoJSON Polygon or MultiPolygon.
     *
     * @param  array<string, mixed>  $geoJson
     */
    public function isPointInBoundary(float $latitude, float $longitude, array $geoJson): bool
    {
        $this->assertValidCoordinates($latitude, $longitude);

        $type = $geoJson['type'] ?? null;
        $coordinates = $geoJson['coordinates'] ?? [];

        if ($type === 'Polygon' && is_array($coordinates)) {
            return $this->pointInPolygonRings($longitude, $latitude, $coordinates);
        }

        if ($type === 'MultiPolygon' && is_array($coordinates)) {
            foreach ($coordinates as $polygon) {
                if (is_array($polygon) && $this->pointInPolygonRings($longitude, $latitude, $polygon)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * @param  array<int, array<int, array{0: float|int, 1: float|int}>>  $rings
     */
    private function pointInPolygonRings(float $x, float $y, array $rings): bool
    {
        if ($rings === [] || ! $this->pointInRing($x, $y, $rings[0])) {
            return false;
        }

        // Exclude holes if present.
        for ($i = 1, $total = count($rings); $i < $total; $i++) {
            if ($this->pointInRing($x, $y, $rings[$i])) {
                return false;
            }
        }

        return true;
    }

    /**
     * Ray-casting algorithm on a linear ring of [lng, lat] pairs.
     *
     * @param  array<int, array{0: float|int, 1: float|int}>  $ring
     */
    private function pointInRing(float $x, float $y, array $ring): bool
    {
        $inside = false;
        $count = count($ring);

        if ($count < 4) {
            return false;
        }

        for ($i = 0, $j = $count - 1; $i < $count; $j = $i++) {
            $xi = (float) $ring[$i][0];
            $yi = (float) $ring[$i][1];
            $xj = (float) $ring[$j][0];
            $yj = (float) $ring[$j][1];

            $intersects = (($yi > $y) !== ($yj > $y))
                && ($x < ($xj - $xi) * ($y - $yi) / (($yj - $yi) ?: 1e-12) + $xi);

            if ($intersects) {
                $inside = ! $inside;
            }
        }

        return $inside;
    }

    private function assertValidCoordinates(float $latitude, float $longitude): void
    {
        if ($latitude < -90.0 || $latitude > 90.0 || $longitude < -180.0 || $longitude > 180.0) {
            throw new InvalidArgumentException('Koordinat WGS84 berada di luar rentang valid.');
        }
    }
}
