<?php

declare(strict_types=1);

namespace App\HotelReservations\Domain\Exception;

use App\Shared\Domain\Exception\DomainException;

final class InvalidGuestCountException extends DomainException
{
    public const string BELOW_MINIMUM = 'below_minimum';
    public const string EXCEEDS_CAPACITY = 'exceeds_capacity';

    public function __construct(string $type, array $context = [])
    {
        $message = match ($type) {
            self::BELOW_MINIMUM => 'Guest count must be at least 1',
            self::EXCEEDS_CAPACITY => \sprintf(
                'Room type "%s" can only accommodate %d guests, requested %d',
                $context['roomType'],
                $context['maxCapacity'],
                $context['requested']
            ),
            default => 'Invalid guest count provided',
        };

        parent::__construct($message);
    }
}
