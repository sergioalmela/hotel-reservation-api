<?php

declare(strict_types=1);

namespace App\HotelReservations\Application\Query\GetHotelUserMetrics;

final readonly class GetHotelUserMetricsResponse
{
    public function __construct(
        public string $hotelId,
        public int $uniqueUsersCount,
        public string $generatedAt,
    ) {
    }

    public function toArray(): array
    {
        return [
            'data' => [
                [
                    'id' => $this->hotelId,
                    'users' => $this->uniqueUsersCount,
                ],
            ],
        ];
    }
}
