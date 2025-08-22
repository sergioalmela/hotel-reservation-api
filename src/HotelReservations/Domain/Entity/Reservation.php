<?php

declare(strict_types=1);

namespace App\HotelReservations\Domain\Entity;

use App\HotelReservations\Domain\Event\ReservationCreatedEvent;
use App\HotelReservations\Domain\ValueObject\HotelId;
use App\HotelReservations\Domain\ValueObject\MoneyAmount;
use App\HotelReservations\Domain\ValueObject\ReservationId;
use App\HotelReservations\Domain\ValueObject\ReservationPeriod;
use App\HotelReservations\Domain\ValueObject\ReservationRoom;
use App\HotelReservations\Domain\ValueObject\RoomId;
use App\HotelReservations\Domain\ValueObject\RoomType;
use App\Shared\Domain\Entity\AggregateRoot;
use DateTimeImmutable;
use InvalidArgumentException;

final class Reservation extends AggregateRoot
{
    /**
     * @param ReservationRoom[] $rooms
     */
    private function __construct(
        private readonly ReservationId $reservationId,
        private readonly HotelId $hotelId,
        private readonly string $userId,
        private readonly ReservationPeriod $reservationPeriod,
        private readonly array $rooms,
    ) {
    }

    /**
     * @param ReservationRoom[] $rooms
     */
    public static function create(
        HotelId $hotelId,
        string $userId,
        ReservationPeriod $reservationPeriod,
        array $rooms,
    ): self {
        if ([] === $rooms) {
            throw new InvalidArgumentException('Reservation must have at least one room assignment');
        }

        $reservation = new self(
            ReservationId::generate(),
            $hotelId,
            $userId,
            $reservationPeriod,
            $rooms
        );

        $reservation->recordEvent(
            new ReservationCreatedEvent(
                $reservation->reservationId(),
                $hotelId,
                \count($rooms),
                $userId,
                $reservationPeriod
            )
        );

        return $reservation;
    }

    public static function fromPrimitives(
        string $id,
        string $hotelId,
        string $userId,
        string $checkIn,
        string $checkOut,
        array $rooms,
    ): self {
        return new self(
            ReservationId::fromPrimitives($id),
            HotelId::fromPrimitives($hotelId),
            $userId,
            ReservationPeriod::fromPrimitives($checkIn, $checkOut),
            array_map(
                fn (array $roomData): ReservationRoom => ReservationRoom::fromPrimitives(
                    RoomId::fromPrimitives($roomData['id']),
                    RoomType::fromPrimitives($roomData['type']),
                    $roomData['guest_count'],
                    MoneyAmount::fromPrimitives($roomData['price'])
                ),
                $rooms
            )
        );
    }

    public function reservationId(): ReservationId
    {
        return $this->reservationId;
    }

    public function hotelId(): HotelId
    {
        return $this->hotelId;
    }

    public function totalGuestCount(): int
    {
        return array_sum(array_map(
            fn (ReservationRoom $reservationRoom): int => $reservationRoom->guestCount(),
            $this->rooms
        ));
    }

    public function checkIn(): DateTimeImmutable
    {
        return $this->reservationPeriod->checkIn();
    }

    public function checkOut(): DateTimeImmutable
    {
        return $this->reservationPeriod->checkOut();
    }

    public function userId(): string
    {
        return $this->userId;
    }

    public function overlaps(ReservationPeriod $reservationPeriod): bool
    {
        return $this->reservationPeriod->overlaps($reservationPeriod);
    }

    public function equals(self $other): bool
    {
        return $this->reservationId->equals($other->reservationId);
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->reservationId->value(),
            'hotel_id' => $this->hotelId->value(),
            'user_id' => $this->userId,
            'check_in' => $this->reservationPeriod->checkIn()->format('Y-m-d'),
            'check_out' => $this->reservationPeriod->checkOut()->format('Y-m-d'),
            'nights' => $this->reservationPeriod->getNights(),
            'total_guest_count' => $this->totalGuestCount(),
            'rooms' => $this->rooms,
        ];
    }
}
