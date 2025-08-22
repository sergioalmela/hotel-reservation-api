<?php

declare(strict_types=1);

namespace App\HotelReservations\Domain\Event;

use App\HotelReservations\Domain\ValueObject\HotelId;
use App\HotelReservations\Domain\ValueObject\ReservationId;
use App\HotelReservations\Domain\ValueObject\ReservationPeriod;
use App\Shared\Domain\Event\BaseDomainEvent;
use DateTimeImmutable;

final readonly class ReservationCreatedEvent extends BaseDomainEvent
{
    public function __construct(
        ReservationId $reservationId,
        private HotelId $hotelId,
        private int $roomCount,
        private string $userId,
        private ReservationPeriod $reservationPeriod,
        ?DateTimeImmutable $occurredOn = null,
    ) {
        parent::__construct(
            $reservationId->value(),
            $occurredOn ?? new DateTimeImmutable()
        );
    }

    public function eventType(): string
    {
        return 'hotel_reservations.reservation.created';
    }

    public function eventVersion(): int
    {
        return 1;
    }

    public function hotelId(): HotelId
    {
        return $this->hotelId;
    }

    public function roomCount(): int
    {
        return $this->roomCount;
    }

    public function userId(): string
    {
        return $this->userId;
    }

    public function checkIn(): DateTimeImmutable
    {
        return $this->reservationPeriod->checkIn();
    }

    public function checkOut(): DateTimeImmutable
    {
        return $this->reservationPeriod->checkOut();
    }

    public function payload(): array
    {
        return [
            'hotel_id' => $this->hotelId->value(),
            'room_count' => $this->roomCount,
            'user_id' => $this->userId,
            'check_in' => $this->reservationPeriod->checkIn()->format('Y-m-d'),
            'check_out' => $this->reservationPeriod->checkOut()->format('Y-m-d'),
            'nights' => $this->reservationPeriod->getNights(),
        ];
    }
}
