<?php

declare(strict_types=1);

namespace App\HotelReservations\Infrastructure\Http\Controller;

use App\HotelReservations\Application\Query\GetHotelDetails\GetHotelDetailsQuery;
use App\Shared\Infrastructure\Http\Controller\BaseController;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

final class GetHotelDetailsController extends BaseController
{
    #[Route('/api/hotels/{hotelId}', name: 'get_hotel_details', methods: ['GET'])]
    #[OA\Get(
        path: '/api/hotels/{hotelId}',
        summary: 'Get hotel details with available rooms',
        description: 'Returns hotel basic information and list of all rooms',
        tags: ['Hotels']
    )]
    #[OA\Parameter(
        name: 'hotelId',
        description: 'Hotel unique identifier (UUID)',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'string', format: 'uuid', example: '03ca0b15-83cc-4f91-87ce-a89010facbb7')
    )]
    #[OA\Response(
        response: 200,
        description: 'Hotel details with rooms',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'hotel_id', type: 'string', example: '03ca0b15-83cc-4f91-87ce-a89010facbb7'),
                new OA\Property(property: 'name', type: 'string', example: 'Grand Hotel Barcelona'),
                new OA\Property(property: 'city', type: 'string', example: 'Barcelona'),
                new OA\Property(property: 'country', type: 'string', example: 'Spain'),
                new OA\Property(property: 'total_rooms', type: 'integer', example: 5),
                new OA\Property(
                    property: 'rooms',
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'room_id', type: 'string', example: 'e326aef8-b828-4892-930c-a6e76c158496'),
                            new OA\Property(property: 'number', type: 'string', example: '101'),
                            new OA\Property(property: 'type', type: 'string', example: 'standard'),
                            new OA\Property(property: 'price_per_night', type: 'integer', example: 12000),
                        ],
                        type: 'object'
                    ),
                    example: [
                        [
                            'room_id' => 'e326aef8-b828-4892-930c-a6e76c158496',
                            'number' => '101',
                            'type' => 'standard',
                            'price_per_night' => 12000,
                        ],
                        [
                            'room_id' => '1d7d173c-4f10-4829-ba4c-027c680cd3c3',
                            'number' => '103',
                            'type' => 'deluxe',
                            'price_per_night' => 18000,
                        ],
                        [
                            'room_id' => 'c2094301-58ed-483f-b205-b73f180e6751',
                            'number' => '301',
                            'type' => 'suite',
                            'price_per_night' => 35000,
                        ],
                    ]
                ),
            ],
            type: 'object'
        )
    )]
    #[OA\Response(
        response: 404,
        description: 'Hotel not found',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'error', type: 'string', example: 'Hotel not found'),
            ],
            type: 'object'
        )
    )]
    public function __invoke(Request $request, string $hotelId): JsonResponse
    {
        $getHotelDetailsQuery = new GetHotelDetailsQuery($hotelId);

        $response = $this->ask($getHotelDetailsQuery);

        return $this->jsonResponse($response->toArray());
    }
}
