<?php

declare(strict_types=1);

namespace App\Tests\HotelReservations\Domain\ValueObject;

use App\HotelReservations\Domain\Exception\InvalidGuestCountException;
use App\HotelReservations\Domain\ValueObject\ReservationItem;
use App\HotelReservations\Domain\ValueObject\RoomType;
use PHPUnit\Framework\TestCase;

final class ReservationItemTest extends TestCase
{
    public function testCreateValidReservationItem(): void
    {
        $item = ReservationItem::of(RoomType::standard(), 2, 3);

        self::assertTrue($item->roomType()->equals(RoomType::standard()));
        self::assertSame(2, $item->roomCount());
        self::assertSame(3, $item->guestCount());
    }

    public function testCreateWithZeroRoomCountThrowsException(): void
    {
        $this->expectException(InvalidGuestCountException::class);
        $this->expectExceptionMessage('Invalid guest count provided');

        ReservationItem::of(RoomType::standard(), 0, 2);
    }

    public function testCreateWithZeroGuestCountThrowsException(): void
    {
        $this->expectException(InvalidGuestCountException::class);
        $this->expectExceptionMessage('Invalid guest count provided');

        ReservationItem::of(RoomType::standard(), 1, 0);
    }

    public function testCreateWithExcessiveGuestCountThrowsException(): void
    {
        $this->expectException(InvalidGuestCountException::class);
        $this->expectExceptionMessage('Invalid guest count provided');

        ReservationItem::of(RoomType::standard(), 1, 5);
    }

    public function testRoomTypeCapacityValidation(): void
    {
        ReservationItem::of(RoomType::standard(), 1, 2);
        ReservationItem::of(RoomType::deluxe(), 1, 2);
        ReservationItem::of(RoomType::suite(), 1, 4);

        $this->expectException(InvalidGuestCountException::class);
        ReservationItem::of(RoomType::standard(), 1, 3);
    }

    public function testMultipleRoomsIncreaseCapacity(): void
    {
        $item = ReservationItem::of(RoomType::standard(), 2, 4);

        self::assertSame(2, $item->roomCount());
        self::assertSame(4, $item->guestCount());
    }

    public function testFromPrimitives(): void
    {
        $item = ReservationItem::fromPrimitives('deluxe', 1, 2);

        self::assertTrue($item->roomType()->equals(RoomType::deluxe()));
        self::assertSame(1, $item->roomCount());
        self::assertSame(2, $item->guestCount());
    }

    public function testEquality(): void
    {
        $item1 = ReservationItem::of(RoomType::standard(), 2, 3);
        $item2 = ReservationItem::of(RoomType::standard(), 2, 3);
        $item3 = ReservationItem::of(RoomType::deluxe(), 2, 3);

        self::assertTrue($item1->equals($item2));
        self::assertFalse($item1->equals($item3));
    }
}
