<?php

declare(strict_types=1);

namespace App\HotelReservations\Domain\Entity;

use App\HotelReservations\Domain\ValueObject\HotelId;
use App\HotelReservations\Domain\ValueObject\HotelName;
use App\HotelReservations\Domain\ValueObject\MoneyAmount;
use App\HotelReservations\Domain\ValueObject\RoomType;
use App\Shared\Domain\Entity\AggregateRoot;

final class Hotel extends AggregateRoot
{
    /** @var Room[] */
    private array $rooms = [];

    private function __construct(
        private readonly HotelId $hotelId,
        private readonly HotelName $hotelName,
        private readonly string $city,
        private readonly string $country,
    ) {
    }

    public static function create(
        HotelName $hotelName,
        string $city,
        string $country,
    ): self {
        return new self(
            HotelId::generate(),
            $hotelName,
            $city,
            $country
        );
    }

    public static function fromPrimitives(
        string $id,
        string $name,
        string $city,
        string $country,
    ): self {
        return new self(
            HotelId::fromPrimitives($id),
            HotelName::fromPrimitives($name),
            $city,
            $country
        );
    }

    public function hotelId(): HotelId
    {
        return $this->hotelId;
    }

    public function name(): HotelName
    {
        return $this->hotelName;
    }

    public function city(): string
    {
        return $this->city;
    }

    public function country(): string
    {
        return $this->country;
    }

    public function addRoom(string $number, RoomType $roomType, MoneyAmount $moneyAmount): Room
    {
        $room = Room::create($this->hotelId, $number, $roomType, $moneyAmount);
        $this->rooms[] = $room;

        return $room;
    }

    /**
     * @return Room[]
     */
    public function rooms(): array
    {
        return $this->rooms;
    }

    /**
     * @param Room[] $rooms
     */
    public function setRooms(array $rooms): void
    {
        $this->rooms = $rooms;
    }

    public function totalRooms(): int
    {
        return \count($this->rooms);
    }

    public function equals(self $other): bool
    {
        return $this->hotelId->equals($other->hotelId);
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->hotelId->value(),
            'name' => $this->hotelName->value(),
            'city' => $this->city,
            'country' => $this->country,
            'total_rooms' => $this->totalRooms(),
            'rooms' => array_map(fn (Room $room): array => $room->toPrimitives(), $this->rooms),
        ];
    }
}
