<?php

declare(strict_types=1);

namespace App\HotelReservations\Domain\ValueObject;

use App\HotelReservations\Domain\Exception\InvalidGuestCountException;

final readonly class ReservationItem
{
    private function __construct(
        private RoomType $roomType,
        private int $roomCount,
        private int $guestCount,
    ) {
    }

    public static function of(RoomType $roomType, int $roomCount, int $guestCount): self
    {
        if ($roomCount < 1) {
            throw new InvalidGuestCountException('Room count must be at least 1');
        }

        if ($guestCount < 1) {
            throw new InvalidGuestCountException('Guest count must be at least 1');
        }

        $maxGuestsPerRoom = $roomType->getBaseCapacity();
        if ($guestCount > ($maxGuestsPerRoom * $roomCount)) {
            throw new InvalidGuestCountException(\sprintf('Guest count %d exceeds maximum capacity for %d %s rooms (max: %d guests)', $guestCount, $roomCount, $roomType->value(), $maxGuestsPerRoom * $roomCount));
        }

        return new self($roomType, $roomCount, $guestCount);
    }

    public static function fromPrimitives(
        string $roomType,
        int $roomCount,
        int $guestCount,
    ): self {
        return new self(
            RoomType::fromPrimitives($roomType),
            $roomCount,
            $guestCount
        );
    }

    public function roomType(): RoomType
    {
        return $this->roomType;
    }

    public function roomCount(): int
    {
        return $this->roomCount;
    }

    public function guestCount(): int
    {
        return $this->guestCount;
    }

    public function equals(self $other): bool
    {
        return $this->roomType->equals($other->roomType)
            && $this->roomCount === $other->roomCount
            && $this->guestCount === $other->guestCount;
    }
}
