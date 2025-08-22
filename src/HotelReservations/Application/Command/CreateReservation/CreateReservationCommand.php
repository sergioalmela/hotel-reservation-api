<?php

declare(strict_types=1);

namespace App\HotelReservations\Application\Command\CreateReservation;

use App\Shared\Domain\Bus\Command\Command;

final readonly class CreateReservationCommand implements Command
{
    /**
     * @param array $roomRequests Array of ['room_type' => string, 'room_count' => int, 'guest_count' => int]
     */
    public function __construct(
        public string $hotelId,
        public array $roomRequests,
        public string $userId,
        public string $checkIn,
        public string $checkOut,
    ) {
    }
}
