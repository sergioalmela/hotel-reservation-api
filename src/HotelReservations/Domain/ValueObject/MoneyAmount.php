<?php

declare(strict_types=1);

namespace App\HotelReservations\Domain\ValueObject;

use App\HotelReservations\Domain\Exception\InvalidMoneyAmountException;
use Stringable;

final readonly class MoneyAmount implements Stringable
{
    private function __construct(private int $value)
    {
    }

    public static function of(int $value): self
    {
        if ($value < 0) {
            throw new InvalidMoneyAmountException('Money amount cannot be negative');
        }

        return new self($value);
    }

    public static function fromPrimitives(int $value): self
    {
        return new self($value);
    }

    public function value(): int
    {
        return $this->value;
    }

    public function toEuros(): float
    {
        return $this->value / 100.0;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return (string) $this->value;
    }
}
