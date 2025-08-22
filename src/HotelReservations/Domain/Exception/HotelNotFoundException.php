<?php

declare(strict_types=1);

namespace App\HotelReservations\Domain\Exception;

use App\Shared\Domain\Exception\DomainException;

final class HotelNotFoundException extends DomainException
{
    public function __construct(string $hotelId)
    {
        parent::__construct("Hotel with ID '{$hotelId}' not found");
    }
}
