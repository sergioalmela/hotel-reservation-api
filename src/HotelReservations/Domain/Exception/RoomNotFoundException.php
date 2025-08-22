<?php

declare(strict_types=1);

namespace App\HotelReservations\Domain\Exception;

use App\Shared\Domain\Exception\DomainException;

final class RoomNotFoundException extends DomainException
{
    public function __construct(string $roomId, string $hotelId)
    {
        parent::__construct("Room with ID '{$roomId}' not found in hotel '{$hotelId}'");
    }
}
