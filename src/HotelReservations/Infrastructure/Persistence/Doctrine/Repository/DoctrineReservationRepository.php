<?php

declare(strict_types=1);

namespace App\HotelReservations\Infrastructure\Persistence\Doctrine\Repository;

use App\HotelReservations\Domain\Entity\Reservation;
use App\HotelReservations\Domain\Repository\ReservationRepository;
use App\HotelReservations\Domain\ValueObject\ReservationId;
use App\Shared\Infrastructure\Persistence\Doctrine\Repository\DoctrineRepository;

final class DoctrineReservationRepository extends DoctrineRepository implements ReservationRepository
{
    public function save(Reservation $reservation): void
    {
        $this->persist($reservation);
    }

    public function findById(ReservationId $reservationId): ?Reservation
    {
        return $this->repository(Reservation::class)->find($reservationId);
    }
}
