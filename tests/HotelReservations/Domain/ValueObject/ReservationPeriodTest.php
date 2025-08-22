<?php

declare(strict_types=1);

namespace App\Tests\HotelReservations\Domain\ValueObject;

use App\HotelReservations\Domain\Exception\InvalidReservationPeriodException;
use App\HotelReservations\Domain\ValueObject\ReservationPeriod;
use App\HotelReservations\Domain\ValueObject\RoomType;
use App\Tests\HotelReservations\Infrastructure\Testing\Helpers\TestDataHelper;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class ReservationPeriodTest extends TestCase
{
    public function testCreateValidReservationPeriod(): void
    {
        $checkIn = TestDataHelper::validCheckInDate();
        $checkOut = TestDataHelper::validCheckOutDate();

        $period = ReservationPeriod::of($checkIn, $checkOut);

        self::assertSame($checkIn, $period->checkIn());
        self::assertSame($checkOut, $period->checkOut());
        self::assertSame(2, $period->getDays());
        self::assertSame(2, $period->getNights());
    }

    public function testCreateFromPrimitives(): void
    {
        $checkInString = TestDataHelper::validCheckInString();
        $checkOutString = TestDataHelper::validCheckOutString();

        $period = ReservationPeriod::fromPrimitives($checkInString, $checkOutString);

        self::assertSame($checkInString, $period->checkIn()->format('Y-m-d'));
        self::assertSame($checkOutString, $period->checkOut()->format('Y-m-d'));
    }

    public function testShouldThrowExceptionWhenCheckOutBeforeCheckIn(): void
    {
        $checkIn = new DateTimeImmutable('tomorrow');
        $checkOut = new DateTimeImmutable('today');

        $this->expectException(InvalidReservationPeriodException::class);
        $this->expectExceptionMessage('Check-out date must be after check-in date');

        ReservationPeriod::of($checkIn, $checkOut);
    }

    public function testShouldThrowExceptionWhenCheckOutEqualsCheckIn(): void
    {
        $date = new DateTimeImmutable('tomorrow');

        $this->expectException(InvalidReservationPeriodException::class);
        $this->expectExceptionMessage('Check-out date must be after check-in date');

        ReservationPeriod::of($date, $date);
    }

    public function testShouldThrowExceptionForPastCheckInDate(): void
    {
        $yesterday = new DateTimeImmutable('yesterday');
        $tomorrow = new DateTimeImmutable('tomorrow');

        $this->expectException(InvalidReservationPeriodException::class);
        $this->expectExceptionMessage('Cannot make reservations for past dates');

        ReservationPeriod::of($yesterday, $tomorrow);
    }

    public function testShouldThrowExceptionForTooLongStay(): void
    {
        $checkIn = new DateTimeImmutable('+30 days');
        $checkOut = new DateTimeImmutable('+65 days');

        $this->expectException(InvalidReservationPeriodException::class);
        $this->expectExceptionMessage('Maximum stay duration is 30 days, requested 35 days');

        ReservationPeriod::of($checkIn, $checkOut);
    }

    public function testShouldThrowExceptionForTooFarInAdvance(): void
    {
        $checkIn = new DateTimeImmutable('+2 years');
        $checkOut = new DateTimeImmutable('+2 years +2 days');

        $this->expectException(InvalidReservationPeriodException::class);
        $this->expectExceptionMessage('Cannot book more than 365 days in advance');

        ReservationPeriod::of($checkIn, $checkOut);
    }

    public function testShouldThrowExceptionForInvalidDateFormat(): void
    {
        $this->expectException(InvalidReservationPeriodException::class);
        $this->expectExceptionMessage('Invalid date format provided');

        ReservationPeriod::fromPrimitives('invalid-date', 'another-invalid-date');
    }

    public function testCalculateDaysAndNights(): void
    {
        $oneDayPeriod = ReservationPeriod::fromPrimitives(
            TestDataHelper::validCheckInString('+30 days'),
            TestDataHelper::validCheckInString('+31 days')
        );
        self::assertSame(1, $oneDayPeriod->getDays());
        self::assertSame(1, $oneDayPeriod->getNights());

        $twoDayPeriod = ReservationPeriod::fromPrimitives(
            TestDataHelper::validCheckInString(),
            TestDataHelper::validCheckOutString()
        );
        self::assertSame(2, $twoDayPeriod->getDays());
        self::assertSame(2, $twoDayPeriod->getNights());

        $sevenDayPeriod = ReservationPeriod::fromPrimitives(
            TestDataHelper::validCheckInString('+30 days'),
            TestDataHelper::validCheckInString('+37 days')
        );
        self::assertSame(7, $sevenDayPeriod->getDays());
        self::assertSame(7, $sevenDayPeriod->getNights());
    }

    public function testOverlapsDetection(): void
    {
        $period1 = ReservationPeriod::fromPrimitives(
            TestDataHelper::validCheckInString('+30 days'),
            TestDataHelper::validCheckInString('+32 days')
        );

        $overlappingPeriod = ReservationPeriod::fromPrimitives(
            TestDataHelper::validCheckInString('+31 days'),
            TestDataHelper::validCheckInString('+33 days')
        );

        $touchingPeriod = ReservationPeriod::fromPrimitives(
            TestDataHelper::validCheckInString('+32 days'),
            TestDataHelper::validCheckInString('+34 days')
        );

        $separatePeriod = ReservationPeriod::fromPrimitives(
            TestDataHelper::validCheckInString('+25 days'),
            TestDataHelper::validCheckInString('+27 days')
        );

        self::assertTrue($period1->overlaps($overlappingPeriod));
        self::assertTrue($overlappingPeriod->overlaps($period1));
        self::assertFalse($period1->overlaps($touchingPeriod));
        self::assertFalse($period1->overlaps($separatePeriod));
    }

    public function testContainsDate(): void
    {
        $period = ReservationPeriod::fromPrimitives(
            TestDataHelper::validCheckInString('+30 days'),
            TestDataHelper::validCheckInString('+33 days')
        );

        $checkInDate = new DateTimeImmutable('+30 days');
        $middleDate = new DateTimeImmutable('+31 days');
        $checkOutDate = new DateTimeImmutable('+33 days');
        $outsideDate = new DateTimeImmutable('+35 days');

        self::assertTrue($period->contains($checkInDate));
        self::assertTrue($period->contains($middleDate));
        self::assertFalse($period->contains($checkOutDate));
        self::assertFalse($period->contains($outsideDate));
    }

    public function testIsWeekendDetection(): void
    {
        $mondayToWednesday = ReservationPeriod::fromPrimitives('2026-03-09', '2026-03-11');
        $fridayToSunday = ReservationPeriod::fromPrimitives('2026-03-13', '2026-03-15');
        $saturdayOnly = ReservationPeriod::fromPrimitives('2026-03-14', '2026-03-15');

        self::assertFalse($mondayToWednesday->isWeekend());
        self::assertTrue($fridayToSunday->isWeekend());
        self::assertTrue($saturdayOnly->isWeekend());
    }

    public function testMeetsMinimumForRoomType(): void
    {
        $oneNightPeriod = ReservationPeriod::fromPrimitives(
            TestDataHelper::validCheckInString('+30 days'),
            TestDataHelper::validCheckInString('+31 days')
        );
        $twoNightPeriod = ReservationPeriod::fromPrimitives(
            TestDataHelper::validCheckInString('+30 days'),
            TestDataHelper::validCheckInString('+32 days')
        );
        $threeNightPeriod = ReservationPeriod::fromPrimitives(
            TestDataHelper::validCheckInString('+30 days'),
            TestDataHelper::validCheckInString('+33 days')
        );

        self::assertTrue($oneNightPeriod->meetsMinimumFor(RoomType::standard()));
        self::assertTrue($twoNightPeriod->meetsMinimumFor(RoomType::standard()));

        self::assertFalse($oneNightPeriod->meetsMinimumFor(RoomType::deluxe()));
        self::assertTrue($twoNightPeriod->meetsMinimumFor(RoomType::deluxe()));

        self::assertFalse($oneNightPeriod->meetsMinimumFor(RoomType::suite()));
        self::assertTrue($twoNightPeriod->meetsMinimumFor(RoomType::suite()));
        self::assertTrue($threeNightPeriod->meetsMinimumFor(RoomType::suite()));
    }

    public function testEquality(): void
    {
        $period1 = ReservationPeriod::fromPrimitives(
            TestDataHelper::validCheckInString('+30 days'),
            TestDataHelper::validCheckInString('+32 days')
        );
        $period2 = ReservationPeriod::fromPrimitives(
            TestDataHelper::validCheckInString('+30 days'),
            TestDataHelper::validCheckInString('+32 days')
        );
        $differentPeriod = ReservationPeriod::fromPrimitives(
            TestDataHelper::validCheckInString('+31 days'),
            TestDataHelper::validCheckInString('+33 days')
        );

        self::assertTrue($period1->equals($period2));
        self::assertFalse($period1->equals($differentPeriod));
    }

    public function testToPrimitives(): void
    {
        $checkIn = TestDataHelper::validCheckInString('+30 days');
        $checkOut = TestDataHelper::validCheckInString('+33 days');
        $period = ReservationPeriod::fromPrimitives($checkIn, $checkOut);

        $primitives = $period->toPrimitives();

        self::assertSame($checkIn, $primitives['check_in']);
        self::assertSame($checkOut, $primitives['check_out']);
        self::assertSame(3, $primitives['days']);
        self::assertSame(3, $primitives['nights']);
    }

    public function testToString(): void
    {
        $checkIn = TestDataHelper::validCheckInString('+30 days');
        $checkOut = TestDataHelper::validCheckInString('+33 days');
        $period = ReservationPeriod::fromPrimitives($checkIn, $checkOut);

        $string = (string) $period;

        self::assertSame("$checkIn to $checkOut (3 nights)", $string);
    }

    public function testEdgeCasesForBusinessRules(): void
    {
        $maxStayPeriod = ReservationPeriod::of(
            new DateTimeImmutable('+30 days'),
            new DateTimeImmutable('+60 days')
        );
        self::assertSame(30, $maxStayPeriod->getDays());
        self::assertSame(30, $maxStayPeriod->getNights());

        $maxAdvancePeriod = ReservationPeriod::of(
            new DateTimeImmutable('+365 days'),
            new DateTimeImmutable('+366 days')
        );
        self::assertSame(1, $maxAdvancePeriod->getDays());
        self::assertSame(1, $maxAdvancePeriod->getNights());
    }
}
