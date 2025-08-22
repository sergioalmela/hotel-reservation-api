<?php

declare(strict_types=1);

namespace App\HotelReservations\Application\Query\GetHotelUserMetrics;

/**
 * DTO for hotel user metrics data from read model.
 */
final readonly class HotelUserMetricsData
{
    public function __construct(
        public string $hotelId,
        public int $uniqueUsersCount,
        public string $generatedAt,
    ) {
    }
}
