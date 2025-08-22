<?php

declare(strict_types=1);

namespace App\HotelReservations\Domain\ValueObject;

use App\HotelReservations\Domain\Exception\InvalidRoomTypeException;
use Stringable;

final readonly class RoomType implements Stringable
{
    private const array VALID_TYPES = [
        'standard',
        'deluxe',
        'suite',
        'junior_suite',
        'presidential_suite',
        'penthouse',
    ];

    private function __construct(private string $value)
    {
    }

    public static function of(string $value): self
    {
        $trimmedValue = mb_strtolower(mb_trim($value));

        if ('' === $trimmedValue) {
            throw new InvalidRoomTypeException('Room type cannot be empty');
        }

        if (!\in_array($trimmedValue, self::VALID_TYPES, true)) {
            throw new InvalidRoomTypeException(\sprintf('Invalid room type "%s". Valid types are: %s', $value, implode(', ', self::VALID_TYPES)));
        }

        return new self($trimmedValue);
    }

    public static function fromPrimitives(string $value): self
    {
        return new self($value);
    }

    public static function standard(): self
    {
        return new self('standard');
    }

    public static function deluxe(): self
    {
        return new self('deluxe');
    }

    public static function suite(): self
    {
        return new self('suite');
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(self $roomType): bool
    {
        return $this->value === $roomType->value;
    }

    public function isStandard(): bool
    {
        return 'standard' === $this->value;
    }

    public function isDeluxe(): bool
    {
        return 'deluxe' === $this->value;
    }

    public function isSuite(): bool
    {
        return \in_array($this->value, ['suite', 'junior_suite', 'presidential_suite'], true);
    }

    public function isPremium(): bool
    {
        return \in_array($this->value, ['deluxe', 'suite', 'junior_suite', 'presidential_suite', 'penthouse'], true);
    }

    public function getBaseCapacity(): int
    {
        return match ($this->value) {
            'standard' => 2,
            'deluxe' => 2,
            'suite' => 4,
            'junior_suite' => 3,
            'presidential_suite' => 6,
            'penthouse' => 8,
            default => 2,
        };
    }

    public function getPriceMultiplier(): float
    {
        return match ($this->value) {
            'standard' => 1.0,
            'deluxe' => 1.5,
            'suite' => 2.0,
            'junior_suite' => 1.8,
            'presidential_suite' => 3.5,
            'penthouse' => 5.0,
            default => 1.0,
        };
    }

    public function getMinimumNights(): int
    {
        return match ($this->value) {
            'standard' => 1,
            'deluxe' => 2,
            'suite' => 2,
            'junior_suite' => 2,
            'presidential_suite' => 2,
            'penthouse' => 2,
            default => 1,
        };
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
