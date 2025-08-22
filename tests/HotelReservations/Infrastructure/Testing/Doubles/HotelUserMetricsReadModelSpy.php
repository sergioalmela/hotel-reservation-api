<?php

declare(strict_types=1);

namespace App\Tests\HotelReservations\Infrastructure\Testing\Doubles;

use App\HotelReservations\Application\Query\GetHotelUserMetrics\HotelUserMetricsData;
use App\HotelReservations\Application\Query\GetHotelUserMetrics\HotelUserMetricsReadModel;

final class HotelUserMetricsReadModelSpy implements HotelUserMetricsReadModel
{
    private array $metricsData = [];

    public function add(HotelUserMetricsData $metricsData): void
    {
        $this->metricsData[$metricsData->hotelId] = $metricsData;
    }

    public function clean(): void
    {
        $this->metricsData = [];
    }

    public function getMetricsForHotel(string $hotelId): ?HotelUserMetricsData
    {
        return $this->metricsData[$hotelId] ?? null;
    }
}
