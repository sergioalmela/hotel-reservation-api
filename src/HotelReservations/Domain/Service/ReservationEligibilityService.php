<?php

declare(strict_types=1);

namespace App\HotelReservations\Domain\Service;

use App\HotelReservations\Domain\Exception\InvalidReservationPeriodException;
use App\HotelReservations\Domain\ValueObject\ReservationItem;
use App\HotelReservations\Domain\ValueObject\ReservationPeriod;
use App\HotelReservations\Domain\ValueObject\RoomType;

final readonly class ReservationEligibilityService
{
    /**
     * @param ReservationItem[] $reservationItems
     *
     * @throws InvalidReservationPeriodException
     */
    public function validateRoom(
        array $reservationItems,
        ReservationPeriod $reservationPeriod,
    ): void {
        foreach ($reservationItems as $reservationItem) {
            $this->validatePeriodForRoomType($reservationPeriod, $reservationItem->roomType());
        }
    }

    private function validatePeriodForRoomType(
        ReservationPeriod $reservationPeriod,
        RoomType $roomType,
    ): void {
        $minimumNights = $roomType->getMinimumNights();
        if ($reservationPeriod->getNights() < $minimumNights) {
            throw new InvalidReservationPeriodException(\sprintf('Room type "%s" requires minimum %d nights stay, requested %d nights', $roomType->value(), $minimumNights, $reservationPeriod->getNights()));
        }
    }
}
