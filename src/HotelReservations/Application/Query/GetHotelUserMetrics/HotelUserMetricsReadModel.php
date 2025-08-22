<?php

declare(strict_types=1);

namespace App\HotelReservations\Application\Query\GetHotelUserMetrics;

interface HotelUserMetricsReadModel
{
    public function getMetricsForHotel(string $hotelId): ?HotelUserMetricsData;
}
