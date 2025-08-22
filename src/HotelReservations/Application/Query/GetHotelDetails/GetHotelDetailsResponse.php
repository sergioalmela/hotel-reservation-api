<?php

declare(strict_types=1);

namespace App\HotelReservations\Application\Query\GetHotelDetails;

final readonly class GetHotelDetailsResponse
{
    public function __construct(
        public string $id,
        public string $name,
        public string $city,
        public string $country,
        public int $totalRooms,
        public array $availableRooms,
    ) {
    }

    public function toArray(): array
    {
        return [
            'hotel_id' => $this->id,
            'name' => $this->name,
            'city' => $this->city,
            'country' => $this->country,
            'total_rooms' => $this->totalRooms,
            'rooms' => $this->availableRooms,
        ];
    }
}
