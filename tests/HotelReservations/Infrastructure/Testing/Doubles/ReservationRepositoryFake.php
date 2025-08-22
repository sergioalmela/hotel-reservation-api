<?php

declare(strict_types=1);

namespace App\Tests\HotelReservations\Infrastructure\Testing\Doubles;

use App\HotelReservations\Domain\Entity\Reservation;
use App\HotelReservations\Domain\Repository\ReservationRepository;
use App\HotelReservations\Domain\ValueObject\ReservationId;

final class ReservationRepositoryFake implements ReservationRepository
{
    /**
     * @var Reservation[]
     */
    private array $reservations = [];
    private bool $hasChanges = false;
    private array $storedReservations = [];

    public function add(Reservation $reservation): void
    {
        $this->reservations[$reservation->reservationId()->value()] = $reservation;
    }

    public function storeChanged(): bool
    {
        return $this->hasChanges;
    }

    public function stored(): array
    {
        return $this->storedReservations;
    }

    public function clean(): void
    {
        $this->reservations = [];
        $this->storedReservations = [];
        $this->hasChanges = false;
    }

    public function save(Reservation $reservation): void
    {
        $this->reservations[$reservation->reservationId()->value()] = $reservation;
        $this->storedReservations[] = $reservation;
        $this->hasChanges = true;
    }

    public function findById(ReservationId $reservationId): ?Reservation
    {
        return $this->reservations[$reservationId->value()] ?? null;
    }
}
