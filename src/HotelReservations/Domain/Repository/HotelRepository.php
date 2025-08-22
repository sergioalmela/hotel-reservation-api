<?php

declare(strict_types=1);

namespace App\HotelReservations\Domain\Repository;

use App\HotelReservations\Domain\Entity\Hotel;
use App\HotelReservations\Domain\ValueObject\HotelId;

interface HotelRepository
{
    public function save(Hotel $hotel): void;

    public function findById(HotelId $hotelId): ?Hotel;
}
