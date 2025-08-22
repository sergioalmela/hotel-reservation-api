<?php

declare(strict_types=1);

namespace App\HotelReservations\Application\Query\GetHotelDetails;

use App\HotelReservations\Domain\Entity\Hotel;
use App\HotelReservations\Domain\Exception\HotelNotFoundException;
use App\HotelReservations\Domain\Repository\HotelRepository;
use App\HotelReservations\Domain\ValueObject\HotelId;
use App\Shared\Domain\Bus\Query\QueryHandler;

final readonly class GetHotelDetailsQueryHandler implements QueryHandler
{
    public function __construct(
        private HotelRepository $hotelRepository,
    ) {
    }

    public function __invoke(GetHotelDetailsQuery $getHotelDetailsQuery): GetHotelDetailsResponse
    {
        $hotelId = HotelId::of($getHotelDetailsQuery->hotelId);

        $hotel = $this->hotelRepository->findById($hotelId);

        if (!$hotel instanceof Hotel) {
            throw new HotelNotFoundException($getHotelDetailsQuery->hotelId);
        }

        return $this->buildResponse($hotel);
    }

    private function buildResponse(Hotel $hotel): GetHotelDetailsResponse
    {
        $rooms = $hotel->rooms();

        $availableRooms = array_map(
            fn ($room): array => [
                'id' => $room->roomId()->value(),
                'number' => $room->number(),
                'type' => $room->type()->value(),
                'price_per_night' => $room->pricePerNight()->value(),
            ],
            $rooms
        );

        return new GetHotelDetailsResponse(
            id: $hotel->hotelId()->value(),
            name: $hotel->name()->value(),
            city: $hotel->city(),
            country: $hotel->country(),
            totalRooms: $hotel->totalRooms(),
            availableRooms: $availableRooms,
        );
    }
}
