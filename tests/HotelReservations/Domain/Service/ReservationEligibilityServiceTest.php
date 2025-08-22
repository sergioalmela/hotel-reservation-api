<?php

declare(strict_types=1);

namespace App\Tests\HotelReservations\Domain\Service;

use App\HotelReservations\Domain\Exception\InvalidReservationPeriodException;
use App\HotelReservations\Domain\Service\ReservationEligibilityService;
use App\HotelReservations\Domain\ValueObject\ReservationItem;
use App\HotelReservations\Domain\ValueObject\ReservationPeriod;
use App\HotelReservations\Domain\ValueObject\RoomType;
use App\Tests\HotelReservations\Infrastructure\Testing\Helpers\TestDataHelper;
use PHPUnit\Framework\TestCase;

final class ReservationEligibilityServiceTest extends TestCase
{
    private ReservationEligibilityService $service;

    protected function setUp(): void
    {
        $this->service = new ReservationEligibilityService();
    }

    public function testShouldThrowInvalidReservationPeriodExceptionWhenDoesNotMeetMinimumNights(): void
    {
        $period = ReservationPeriod::fromPrimitives(
            TestDataHelper::validCheckInString('+1 day'),
            TestDataHelper::validCheckOutString('+2 days')
        );

        $reservationItems = ReservationItem::fromPrimitives(RoomType::suite()->value(), 1, 2);

        $this->expectException(InvalidReservationPeriodException::class);

        $this->service->validateRoom([$reservationItems], $period);
    }

    public function testShouldNotThrowExceptionWhenReservationPeriodIsValid(): void
    {
        $this->expectNotToPerformAssertions();

        $period = ReservationPeriod::fromPrimitives(
            TestDataHelper::validCheckInString('+30 days'),
            TestDataHelper::validCheckOutString('+32 days')
        );

        $reservationItems = ReservationItem::fromPrimitives(RoomType::standard()->value(), 1, 2);

        $this->service->validateRoom([$reservationItems], $period);
    }
}
