<?php

declare(strict_types=1);

namespace App\Tests\HotelReservations\Domain\ValueObject;

use App\HotelReservations\Domain\Exception\InvalidMoneyAmountException;
use App\HotelReservations\Domain\ValueObject\MoneyAmount;
use PHPUnit\Framework\TestCase;

final class MoneyAmountTest extends TestCase
{
    public function testCreateValidMoneyAmount(): void
    {
        $amount = MoneyAmount::of(1000);

        self::assertSame(1000, $amount->value());
        self::assertSame(10.0, $amount->toEuros());
    }

    public function testCreateWithNegativeAmountThrowsException(): void
    {
        $this->expectException(InvalidMoneyAmountException::class);
        $this->expectExceptionMessage('Money amount cannot be negative');

        MoneyAmount::of(-100);
    }

    public function testToEurosConversion(): void
    {
        $amount1 = MoneyAmount::of(100);
        $amount2 = MoneyAmount::of(1234);

        self::assertSame(1.0, $amount1->toEuros());
        self::assertSame(12.34, $amount2->toEuros());
    }

    public function testEquality(): void
    {
        $amount1 = MoneyAmount::of(1000);
        $amount2 = MoneyAmount::of(1000);
        $amount3 = MoneyAmount::of(2000);

        self::assertTrue($amount1->equals($amount2));
        self::assertFalse($amount1->equals($amount3));
    }
}
