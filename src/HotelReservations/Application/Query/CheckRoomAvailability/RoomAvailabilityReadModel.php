<?php

declare(strict_types=1);

namespace App\HotelReservations\Application\Query\CheckRoomAvailability;

use App\HotelReservations\Domain\Entity\Room;
use App\HotelReservations\Domain\ValueObject\HotelId;
use App\HotelReservations\Domain\ValueObject\ReservationPeriod;

interface RoomAvailabilityReadModel
{
    /**
     * @return Room[]
     */
    public function findAvailableRoomsByTypes(
        HotelId $hotelId,
        array $reservationItems,
        ReservationPeriod $reservationPeriod,
    ): array;
}
