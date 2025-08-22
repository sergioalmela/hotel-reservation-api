<?php

declare(strict_types=1);

namespace App\Tests\HotelReservations\Domain\Service;

use App\HotelReservations\Domain\Entity\Room;
use App\HotelReservations\Domain\Exception\RoomNotAvailableException;
use App\HotelReservations\Domain\Service\RoomAvailabilityValidator;
use App\HotelReservations\Domain\ValueObject\HotelId;
use App\HotelReservations\Domain\ValueObject\MoneyAmount;
use App\HotelReservations\Domain\ValueObject\ReservationItem;
use App\HotelReservations\Domain\ValueObject\RoomId;
use App\HotelReservations\Domain\ValueObject\RoomType;
use PHPUnit\Framework\TestCase;

final class RoomAvailabilityValidatorTest extends TestCase
{
    private RoomAvailabilityValidator $service;

    protected function setUp(): void
    {
        $this->service = new RoomAvailabilityValidator();
    }

    public function testShouldThrowRoomNotAvailableExceptionWhenNoEnoughRoomsAvailable(): void
    {
        $rooms = [
            Room::fromPrimitives(
                RoomId::generate()->value(),
                HotelId::generate()->value(),
                '101',
                RoomType::standard()->value(),
                MoneyAmount::fromPrimitives(100)->value(),
            ),
        ];

        $reservationItems = ReservationItem::fromPrimitives(RoomType::suite()->value(), 2, 2);

        $this->expectException(RoomNotAvailableException::class);
        $this->expectExceptionMessage('Not enough rooms available. Requested: 2 suite rooms, Available: 0');

        $this->service->validateAndAssignRooms([$reservationItems], $rooms);
    }

    public function testShouldThrowRoomNotAvailableExceptionWhenCannotAccommodateGuests(): void
    {
        $rooms = [
            Room::fromPrimitives(
                RoomId::generate()->value(),
                HotelId::generate()->value(),
                '101',
                RoomType::standard()->value(),
                MoneyAmount::fromPrimitives(100)->value(),
            ),
        ];

        $reservationItems = ReservationItem::fromPrimitives(RoomType::standard()->value(), 1, 5);

        $this->expectException(RoomNotAvailableException::class);
        $this->expectExceptionMessage('Room 101 cannot accommodate 5 guests');

        $this->service->validateAndAssignRooms([$reservationItems], $rooms);
    }

    public function testShouldSuccessfullyAssignRoomsWhenAvailable(): void
    {
        $rooms = [
            Room::fromPrimitives(
                RoomId::generate()->value(),
                HotelId::generate()->value(),
                '101',
                RoomType::standard()->value(),
                MoneyAmount::fromPrimitives(15000)->value(),
            ),
            Room::fromPrimitives(
                RoomId::generate()->value(),
                HotelId::generate()->value(),
                '201',
                RoomType::deluxe()->value(),
                MoneyAmount::fromPrimitives(25000)->value(),
            ),
        ];

        $reservationItems = [
            ReservationItem::fromPrimitives(RoomType::standard()->value(), 1, 2),
            ReservationItem::fromPrimitives(RoomType::deluxe()->value(), 1, 1),
        ];

        $result = $this->service->validateAndAssignRooms($reservationItems, $rooms);

        $this->assertCount(2, $result);

        $this->assertSame(2, $result[0]->guestCount());
        $this->assertSame(15000, $result[0]->moneyAmount()->value());

        $this->assertSame(1, $result[1]->guestCount());
        $this->assertSame(25000, $result[1]->moneyAmount()->value());
    }
}
