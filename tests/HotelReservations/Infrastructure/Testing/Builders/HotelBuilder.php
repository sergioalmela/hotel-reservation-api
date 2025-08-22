<?php

declare(strict_types=1);

namespace App\Tests\HotelReservations\Infrastructure\Testing\Builders;

use App\HotelReservations\Domain\Entity\Hotel;
use App\HotelReservations\Domain\ValueObject\HotelId;
use App\HotelReservations\Domain\ValueObject\HotelName;
use App\HotelReservations\Domain\ValueObject\MoneyAmount;
use App\HotelReservations\Domain\ValueObject\RoomType;

final class HotelBuilder
{
    private HotelId $hotelId;
    private HotelName $hotelName;
    private string $city;
    private string $country;

    private function __construct()
    {
        $this->hotelId = HotelId::generate();
        $this->hotelName = HotelName::fromPrimitives('Hotel Name');
        $this->city = 'Default City';
        $this->country = 'Default Country';
    }

    public static function create(): self
    {
        return new self();
    }

    public function withHotelId(HotelId $hotelId): self
    {
        $this->hotelId = $hotelId;

        return $this;
    }

    public function withHotelName(string $hotelName): self
    {
        $this->hotelName = HotelName::fromPrimitives($hotelName);

        return $this;
    }

    public function withHotelCity(string $hotelCity): self
    {
        $this->city = $hotelCity;

        return $this;
    }

    public function withHotelCountry(string $hotelCountry): self
    {
        $this->country = $hotelCountry;

        return $this;
    }

    public function build(): Hotel
    {
        $hotel = Hotel::fromPrimitives(
            $this->hotelId->value(),
            $this->hotelName->value(),
            $this->city,
            $this->country
        );

        $hotel->addRoom('101', RoomType::standard(), MoneyAmount::of(15000));
        $hotel->addRoom('201', RoomType::deluxe(), MoneyAmount::of(25000));
        $hotel->addRoom('301', RoomType::suite(), MoneyAmount::of(45000));

        return $hotel;
    }

    public function buildWithCustomRooms(): Hotel
    {
        return Hotel::fromPrimitives(
            $this->hotelId->value(),
            $this->hotelName->value(),
            $this->city,
            $this->country
        );
    }
}
