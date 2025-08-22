<?php

declare(strict_types=1);

namespace App\HotelReservations\Infrastructure\Persistence\Doctrine\Repository;

use App\HotelReservations\Domain\Entity\Hotel;
use App\HotelReservations\Domain\Repository\HotelRepository;
use App\HotelReservations\Domain\ValueObject\HotelId;
use App\Shared\Infrastructure\Persistence\Doctrine\Repository\DoctrineRepository;

final class DoctrineHotelRepository extends DoctrineRepository implements HotelRepository
{
    public function save(Hotel $hotel): void
    {
        $this->persist($hotel);
    }

    public function findById(HotelId $hotelId): ?Hotel
    {
        $hotel = $this->entityManager()->createQuery('
            SELECT h FROM App\HotelReservations\Domain\Entity\Hotel h
            WHERE h.hotelId = :id
        ')->setParameter('id', $hotelId->value())->getOneOrNullResult();

        if (!$hotel) {
            return null;
        }

        $rooms = $this->entityManager()->createQuery('
            SELECT r FROM App\HotelReservations\Domain\Entity\Room r
            WHERE r.hotelId = :hotelId
        ')->setParameter('hotelId', $hotelId->value())->getResult();

        $hotel->setRooms($rooms);

        return $hotel;
    }
}
