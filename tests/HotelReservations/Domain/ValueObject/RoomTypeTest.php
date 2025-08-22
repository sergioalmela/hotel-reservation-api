<?php

declare(strict_types=1);

namespace App\Tests\HotelReservations\Domain\ValueObject;

use App\HotelReservations\Domain\Exception\InvalidRoomTypeException;
use App\HotelReservations\Domain\ValueObject\RoomType;
use PHPUnit\Framework\TestCase;

final class RoomTypeTest extends TestCase
{
    public function testCreateValidRoomTypes(): void
    {
        $standard = RoomType::of('standard');
        $deluxe = RoomType::of('deluxe');
        $suite = RoomType::of('suite');

        self::assertSame('standard', $standard->value());
        self::assertSame('deluxe', $deluxe->value());
        self::assertSame('suite', $suite->value());
    }

    public function testCreateWithInvalidRoomTypeThrowsException(): void
    {
        $this->expectException(InvalidRoomTypeException::class);
        $this->expectExceptionMessage('Invalid room type "invalid". Valid types are: standard, deluxe, suite, junior_suite, presidential_suite, penthouse');

        RoomType::of('invalid');
    }

    public function testCreateWithEmptyRoomTypeThrowsException(): void
    {
        $this->expectException(InvalidRoomTypeException::class);
        $this->expectExceptionMessage('Room type cannot be empty');

        RoomType::of('');
    }

    public function testTypeCheckers(): void
    {
        $standard = RoomType::standard();
        $deluxe = RoomType::deluxe();
        $suite = RoomType::suite();

        self::assertTrue($standard->isStandard());
        self::assertFalse($deluxe->isStandard());
        self::assertFalse($suite->isStandard());

        self::assertFalse($standard->isDeluxe());
        self::assertTrue($deluxe->isDeluxe());
        self::assertFalse($suite->isDeluxe());

        self::assertFalse($standard->isSuite());
        self::assertFalse($deluxe->isSuite());
        self::assertTrue($suite->isSuite());
    }

    public function testIsPremium(): void
    {
        $standard = RoomType::standard();
        $deluxe = RoomType::deluxe();
        $suite = RoomType::suite();

        self::assertFalse($standard->isPremium());
        self::assertTrue($deluxe->isPremium());
        self::assertTrue($suite->isPremium());
    }

    public function testGetBaseCapacity(): void
    {
        self::assertSame(2, RoomType::standard()->getBaseCapacity());
        self::assertSame(2, RoomType::deluxe()->getBaseCapacity());
        self::assertSame(4, RoomType::suite()->getBaseCapacity());
    }

    public function testGetPriceMultiplier(): void
    {
        self::assertSame(1.0, RoomType::standard()->getPriceMultiplier());
        self::assertSame(1.5, RoomType::deluxe()->getPriceMultiplier());
        self::assertSame(2.0, RoomType::suite()->getPriceMultiplier());
    }

    public function testGetMinimumNights(): void
    {
        self::assertSame(1, RoomType::standard()->getMinimumNights());
        self::assertSame(2, RoomType::deluxe()->getMinimumNights());
        self::assertSame(2, RoomType::suite()->getMinimumNights());
    }

    public function testEquality(): void
    {
        $standard1 = RoomType::standard();
        $standard2 = RoomType::standard();
        $deluxe = RoomType::deluxe();

        self::assertTrue($standard1->equals($standard2));
        self::assertFalse($standard1->equals($deluxe));
    }

    public function testCaseInsensitive(): void
    {
        $roomType = RoomType::of('STANDARD');

        self::assertSame('standard', $roomType->value());
    }

    public function testTrimsWhitespace(): void
    {
        $roomType = RoomType::of('  deluxe  ');

        self::assertSame('deluxe', $roomType->value());
    }

    public function testJuniorSuite(): void
    {
        $juniorSuite = RoomType::of('junior_suite');

        self::assertSame('junior_suite', $juniorSuite->value());
        self::assertTrue($juniorSuite->isSuite());
        self::assertTrue($juniorSuite->isPremium());
        self::assertSame(3, $juniorSuite->getBaseCapacity());
        self::assertSame(1.8, $juniorSuite->getPriceMultiplier());
        self::assertSame(2, $juniorSuite->getMinimumNights());
    }

    public function testPresidentialSuite(): void
    {
        $presidentialSuite = RoomType::of('presidential_suite');

        self::assertSame('presidential_suite', $presidentialSuite->value());
        self::assertTrue($presidentialSuite->isSuite());
        self::assertTrue($presidentialSuite->isPremium());
        self::assertSame(6, $presidentialSuite->getBaseCapacity());
        self::assertSame(3.5, $presidentialSuite->getPriceMultiplier());
        self::assertSame(2, $presidentialSuite->getMinimumNights());
    }

    public function testPenthouse(): void
    {
        $penthouse = RoomType::of('penthouse');

        self::assertSame('penthouse', $penthouse->value());
        self::assertFalse($penthouse->isSuite());
        self::assertTrue($penthouse->isPremium());
        self::assertSame(8, $penthouse->getBaseCapacity());
        self::assertSame(5.0, $penthouse->getPriceMultiplier());
        self::assertSame(2, $penthouse->getMinimumNights());
    }
}
