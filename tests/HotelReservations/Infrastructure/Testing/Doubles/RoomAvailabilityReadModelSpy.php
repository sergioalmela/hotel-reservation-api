<?php

declare(strict_types=1);

namespace App\Tests\HotelReservations\Infrastructure\Testing\Doubles;

use App\HotelReservations\Application\Query\CheckRoomAvailability\RoomAvailabilityReadModel;
use App\HotelReservations\Domain\Entity\Room;
use App\HotelReservations\Domain\ValueObject\HotelId;
use App\HotelReservations\Domain\ValueObject\ReservationPeriod;

final class RoomAvailabilityReadModelSpy implements RoomAvailabilityReadModel
{
    /**
     * @var Room[]
     */
    private array $availableRooms = [];

    public function add(Room $room): void
    {
        $this->availableRooms[] = $room;
    }

    public function clean(): void
    {
        $this->availableRooms = [];
    }

    public function findAvailableRoomsByTypes(
        HotelId $hotelId,
        array $reservationItems,
        ReservationPeriod $reservationPeriod,
    ): array {
        return $this->availableRooms;
    }
}
