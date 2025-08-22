<?php

declare(strict_types=1);

namespace App\Tests\HotelReservations\Domain\ValueObject;

use App\HotelReservations\Domain\ValueObject\MoneyAmount;
use App\HotelReservations\Domain\ValueObject\ReservationRoom;
use App\HotelReservations\Domain\ValueObject\RoomId;
use App\HotelReservations\Domain\ValueObject\RoomType;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class ReservationRoomTest extends TestCase
{
    public function testCreateValidReservationRoom(): void
    {
        $roomId = RoomId::of('550e8400-e29b-41d4-a716-446655440000');
        $roomType = RoomType::standard();
        $moneyAmount = MoneyAmount::of(10000);

        $reservationRoom = ReservationRoom::of($roomId, $roomType, 2, $moneyAmount);

        self::assertTrue($reservationRoom->roomId()->equals($roomId));
        self::assertTrue($reservationRoom->roomType()->equals($roomType));
        self::assertSame(2, $reservationRoom->guestCount());
        self::assertTrue($reservationRoom->moneyAmount()->equals($moneyAmount));
    }

    public function testCreateWithZeroGuestCountThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Guest count must be at least 1');

        ReservationRoom::of(
            RoomId::of('550e8400-e29b-41d4-a716-446655440000'),
            RoomType::standard(),
            0,
            MoneyAmount::of(10000)
        );
    }

    public function testEquality(): void
    {
        $roomId = RoomId::of('550e8400-e29b-41d4-a716-446655440000');
        $roomType = RoomType::standard();
        $moneyAmount = MoneyAmount::of(10000);

        $room1 = ReservationRoom::of($roomId, $roomType, 2, $moneyAmount);
        $room2 = ReservationRoom::of($roomId, $roomType, 2, $moneyAmount);
        $room3 = ReservationRoom::of($roomId, $roomType, 3, $moneyAmount);

        self::assertTrue($room1->equals($room2));
        self::assertFalse($room1->equals($room3));
    }
}
