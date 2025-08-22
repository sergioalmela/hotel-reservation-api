<?php

declare(strict_types=1);

namespace App\HotelReservations\Domain\ValueObject;

use App\HotelReservations\Domain\Exception\InvalidReservationPeriodException;
use DateTimeImmutable;
use Exception;
use Stringable;

final readonly class ReservationPeriod implements Stringable
{
    private const int MAX_STAY_DAYS = 30;
    private const int MAX_ADVANCE_DAYS = 365;

    private function __construct(
        private DateTimeImmutable $checkIn,
        private DateTimeImmutable $checkOut,
    ) {
    }

    public static function of(DateTimeImmutable $checkIn, DateTimeImmutable $checkOut): self
    {
        if ($checkOut <= $checkIn) {
            throw new InvalidReservationPeriodException('Check-out date must be after check-in date');
        }

        $today = new DateTimeImmutable('today');
        if ($checkIn < $today) {
            throw new InvalidReservationPeriodException('Cannot make reservations for past dates');
        }

        $actualDays = self::calculateDays($checkIn, $checkOut);
        if ($actualDays > self::MAX_STAY_DAYS) {
            throw new InvalidReservationPeriodException(\sprintf('Maximum stay duration is %d days, requested %d days', self::MAX_STAY_DAYS, $actualDays));
        }

        $advanceDays = self::calculateDays($today, $checkIn);
        if ($advanceDays > self::MAX_ADVANCE_DAYS) {
            throw new InvalidReservationPeriodException(\sprintf('Cannot book more than %d days in advance', self::MAX_ADVANCE_DAYS));
        }

        return new self($checkIn, $checkOut);
    }

    public static function fromPrimitives(string $checkIn, string $checkOut): self
    {
        try {
            $checkInDate = new DateTimeImmutable($checkIn);
            $checkOutDate = new DateTimeImmutable($checkOut);
        } catch (Exception $e) {
            throw new InvalidReservationPeriodException('Invalid date format provided: '.$e->getMessage());
        }

        return new self($checkInDate, $checkOutDate);
    }

    public function checkIn(): DateTimeImmutable
    {
        return $this->checkIn;
    }

    public function checkOut(): DateTimeImmutable
    {
        return $this->checkOut;
    }

    public function getDays(): int
    {
        return self::calculateDays($this->checkIn, $this->checkOut);
    }

    public function getNights(): int
    {
        return $this->getDays();
    }

    public function overlaps(self $other): bool
    {
        return $this->checkIn < $other->checkOut && $other->checkIn < $this->checkOut;
    }

    public function contains(DateTimeImmutable $date): bool
    {
        return $date >= $this->checkIn && $date < $this->checkOut;
    }

    public function isWeekend(): bool
    {
        $checkInDay = (int) $this->checkIn->format('N');
        $checkOutDay = (int) $this->checkOut->format('N');

        return $checkInDay >= 6 || $checkOutDay >= 6;
    }

    public function meetsMinimumFor(RoomType $roomType): bool
    {
        return $this->getNights() >= $roomType->getMinimumNights();
    }

    public function equals(self $other): bool
    {
        return $this->checkIn->format('Y-m-d') === $other->checkIn->format('Y-m-d')
            && $this->checkOut->format('Y-m-d') === $other->checkOut->format('Y-m-d');
    }

    public function toPrimitives(): array
    {
        return [
            'check_in' => $this->checkIn->format('Y-m-d'),
            'check_out' => $this->checkOut->format('Y-m-d'),
            'days' => $this->getDays(),
            'nights' => $this->getNights(),
        ];
    }

    public function __toString(): string
    {
        return \sprintf(
            '%s to %s (%d nights)',
            $this->checkIn->format('Y-m-d'),
            $this->checkOut->format('Y-m-d'),
            $this->getNights()
        );
    }

    private static function calculateDays(DateTimeImmutable $start, DateTimeImmutable $end): int
    {
        return (int) $start->diff($end)->days;
    }
}
