<?php

declare(strict_types=1);

namespace App\Tests\HotelReservations\Infrastructure\Testing\Helpers;

use DateTimeImmutable;

final class TestDataHelper
{
    public static function validCheckInDate(string $offset = '+30 days'): DateTimeImmutable
    {
        return new DateTimeImmutable($offset);
    }

    public static function validCheckOutDate(string $offset = '+32 days'): DateTimeImmutable
    {
        return new DateTimeImmutable($offset);
    }

    public static function validCheckInString(string $offset = '+30 days'): string
    {
        return self::validCheckInDate($offset)->format('Y-m-d');
    }

    public static function validCheckOutString(string $offset = '+32 days'): string
    {
        return self::validCheckOutDate($offset)->format('Y-m-d');
    }
}
