<?php

declare(strict_types=1);

namespace App\Tests\HotelReservations\Infrastructure\Testing\Doubles;

use App\HotelReservations\Domain\Entity\Hotel;
use App\HotelReservations\Domain\Repository\HotelRepository;
use App\HotelReservations\Domain\ValueObject\HotelId;

final class HotelRepositoryFake implements HotelRepository
{
    /** @var Hotel[] */
    private array $hotels = [];

    public function add(Hotel $hotel): void
    {
        $this->hotels[$hotel->hotelId()->value()] = $hotel;
    }

    public function clean(): void
    {
        $this->hotels = [];
    }

    public function findById(HotelId $hotelId): ?Hotel
    {
        return $this->hotels[$hotelId->value()] ?? null;
    }

    public function save(Hotel $hotel): void
    {
        $this->hotels[$hotel->hotelId()->value()] = $hotel;
    }
}
