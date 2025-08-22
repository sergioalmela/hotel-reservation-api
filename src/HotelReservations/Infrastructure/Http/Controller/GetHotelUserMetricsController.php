<?php

declare(strict_types=1);

namespace App\HotelReservations\Infrastructure\Http\Controller;

use App\HotelReservations\Application\Query\GetHotelUserMetrics\GetHotelUserMetricsQuery;
use App\Shared\Infrastructure\Http\Controller\BaseController;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

final class GetHotelUserMetricsController extends BaseController
{
    #[Route('/api/hotels/{hotelId}/metrics', name: 'get_hotel_user_metrics', methods: ['GET'])]
    #[OA\Get(
        path: '/api/hotels/{hotelId}/metrics',
        summary: 'Get hotel user metrics',
        description: 'Returns statistics about unique users who have booked rooms in this hotel',
        tags: ['Metrics']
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
        description: 'Hotel user metrics',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(
                    property: 'data',
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'id', type: 'string', example: '03ca0b15-83cc-4f91-87ce-a89010facbb7'),
                            new OA\Property(property: 'users', type: 'integer', example: 42),
                        ],
                        type: 'object'
                    )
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
        $getHotelUserMetricsQuery = new GetHotelUserMetricsQuery($hotelId);

        $response = $this->ask($getHotelUserMetricsQuery);

        return $this->jsonResponse($response->toArray());
    }
}
