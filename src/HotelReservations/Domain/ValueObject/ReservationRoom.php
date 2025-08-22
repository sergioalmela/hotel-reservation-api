<?php

declare(strict_types=1);

namespace App\HotelReservations\Domain\ValueObject;

use InvalidArgumentException;

final readonly class ReservationRoom
{
    private function __construct(
        private RoomId $roomId,
        private RoomType $roomType,
        private int $guestCount,
        private MoneyAmount $moneyAmount,
    ) {
    }

    public static function of(RoomId $roomId, RoomType $roomType, int $guestCount, MoneyAmount $moneyAmount): self
    {
        if ($guestCount < 1) {
            throw new InvalidArgumentException('Guest count must be at least 1');
        }

        return new self($roomId, $roomType, $guestCount, $moneyAmount);
    }

    public static function fromPrimitives(RoomId $roomId, RoomType $roomType, int $guestCount, MoneyAmount $moneyAmount): self
    {
        if ($guestCount < 1) {
            throw new InvalidArgumentException('Guest count must be at least 1');
        }

        return new self($roomId, $roomType, $guestCount, $moneyAmount);
    }

    public function roomId(): RoomId
    {
        return $this->roomId;
    }

    public function roomType(): RoomType
    {
        return $this->roomType;
    }

    public function guestCount(): int
    {
        return $this->guestCount;
    }

    public function moneyAmount(): MoneyAmount
    {
        return $this->moneyAmount;
    }

    public function equals(self $other): bool
    {
        return $this->roomId->equals($other->roomId)
            && $this->roomType->equals($other->roomType)
            && $this->guestCount === $other->guestCount
            && $this->moneyAmount->equals($other->moneyAmount);
    }
}
