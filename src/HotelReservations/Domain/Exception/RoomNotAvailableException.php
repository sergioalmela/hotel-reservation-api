<?php

declare(strict_types=1);

namespace App\HotelReservations\Domain\Exception;

use App\HotelReservations\Domain\ValueObject\ReservationPeriod;
use App\HotelReservations\Domain\ValueObject\RoomId;
use App\Shared\Domain\Exception\DomainException;

final class RoomNotAvailableException extends DomainException
{
    public function __construct(RoomId|string $roomId, ?ReservationPeriod $reservationPeriod = null)
    {
        if (\is_string($roomId)) {
            $message = $roomId;
        } else {
            $message = \sprintf(
                'Room "%s" is not available for the selected dates (%s)',
                $roomId->value(),
                $reservationPeriod
            );
        }

        parent::__construct($message);
    }
}
