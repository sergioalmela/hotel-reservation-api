<?php

declare(strict_types=1);

namespace App\HotelReservations\Application\Query\GetHotelDetails;

use App\Shared\Domain\Bus\Query\Query;

final readonly class GetHotelDetailsQuery implements Query
{
    public function __construct(
        public string $hotelId,
    ) {
    }
}
