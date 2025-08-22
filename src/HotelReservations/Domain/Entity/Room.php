<?php

declare(strict_types=1);

namespace App\HotelReservations\Domain\Entity;

use App\HotelReservations\Domain\ValueObject\HotelId;
use App\HotelReservations\Domain\ValueObject\MoneyAmount;
use App\HotelReservations\Domain\ValueObject\RoomId;
use App\HotelReservations\Domain\ValueObject\RoomType;

final readonly class Room
{
    private function __construct(
        private RoomId $roomId,
        private HotelId $hotelId,
        private string $number,
        private RoomType $roomType,
        private MoneyAmount $moneyAmount,
    ) {
    }

    public static function create(
        HotelId $hotelId,
        string $number,
        RoomType $roomType,
        MoneyAmount $moneyAmount,
    ): self {
        return new self(
            RoomId::generate(),
            $hotelId,
            $number,
            $roomType,
            $moneyAmount
        );
    }

    public static function fromPrimitives(
        string $id,
        string $hotelId,
        string $number,
        string $type,
        int $pricePerNight,
    ): self {
        return new self(
            RoomId::fromPrimitives($id),
            HotelId::fromPrimitives($hotelId),
            $number,
            RoomType::fromPrimitives($type),
            MoneyAmount::fromPrimitives($pricePerNight)
        );
    }

    public function roomId(): RoomId
    {
        return $this->roomId;
    }

    public function hotelId(): HotelId
    {
        return $this->hotelId;
    }

    public function number(): string
    {
        return $this->number;
    }

    public function type(): RoomType
    {
        return $this->roomType;
    }

    public function pricePerNight(): MoneyAmount
    {
        return $this->moneyAmount;
    }

    public function equals(self $other): bool
    {
        return $this->roomId->equals($other->roomId);
    }

    public function canAccommodate(int $guestCount): bool
    {
        if ($guestCount <= 0) {
            return false;
        }

        return $guestCount <= $this->roomType->getBaseCapacity();
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->roomId->value(),
            'hotel_id' => $this->hotelId->value(),
            'number' => $this->number,
            'type' => $this->roomType->value(),
            'price_per_night' => $this->moneyAmount->value(),
        ];
    }
}
