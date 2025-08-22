<?php

declare(strict_types=1);

namespace App\HotelReservations\Application\Query\GetHotelUserMetrics;

use App\Shared\Domain\Bus\Query\Query;

final readonly class GetHotelUserMetricsQuery implements Query
{
    public function __construct(
        public string $hotelId,
    ) {
    }
}
