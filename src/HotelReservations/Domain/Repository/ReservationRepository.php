<?php

declare(strict_types=1);

namespace App\HotelReservations\Domain\Repository;

use App\HotelReservations\Domain\Entity\Reservation;
use App\HotelReservations\Domain\ValueObject\ReservationId;

interface ReservationRepository
{
    public function save(Reservation $reservation): void;

    public function findById(ReservationId $reservationId): ?Reservation;
}
