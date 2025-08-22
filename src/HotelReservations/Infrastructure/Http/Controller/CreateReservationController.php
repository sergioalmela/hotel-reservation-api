<?php

declare(strict_types=1);

namespace App\HotelReservations\Infrastructure\Http\Controller;

use App\HotelReservations\Application\Command\CreateReservation\CreateReservationCommand;
use App\Shared\Infrastructure\Http\Controller\BaseController;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Constraints\All;
use Symfony\Component\Validator\Constraints\Choice;
use Symfony\Component\Validator\Constraints\Collection;
use Symfony\Component\Validator\Constraints\Count;
use Symfony\Component\Validator\Constraints\Date;
use Symfony\Component\Validator\Constraints\GreaterThan;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Type;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class CreateReservationController extends BaseController
{
    #[Route('/api/hotels/{hotelId}/reservations', name: 'create_reservation', methods: ['POST'])]
    #[OA\Post(
        path: '/api/hotels/{hotelId}/reservations',
        summary: 'Create a new room reservation',
        description: 'Books a room for the specified period with business rule validation',
        tags: ['Reservations']
    )]
    #[OA\Parameter(
        name: 'hotelId',
        description: 'Hotel unique identifier (UUID)',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'string', format: 'uuid', example: '03ca0b15-83cc-4f91-87ce-a89010facbb7')
    )]
    #[OA\RequestBody(
        description: 'Reservation data for multiple rooms by type and count',
        required: true,
        content: new OA\JsonContent(
            required: ['rooms', 'user_id', 'check_in', 'check_out'],
            properties: [
                new OA\Property(
                    property: 'rooms',
                    type: 'array',
                    items: new OA\Items(
                        required: ['room_type', 'room_count', 'guest_count'],
                        properties: [
                            new OA\Property(property: 'room_type', type: 'string', enum: ['standard', 'deluxe', 'suite'], example: 'standard'),
                            new OA\Property(property: 'room_count', type: 'integer', minimum: 1, example: 2),
                            new OA\Property(property: 'guest_count', type: 'integer', minimum: 1, example: 1),
                        ],
                        type: 'object'
                    ),
                    example: [
                        ['room_type' => 'standard', 'room_count' => 2, 'guest_count' => 1],
                        ['room_type' => 'deluxe', 'room_count' => 1, 'guest_count' => 2],
                    ]
                ),
                new OA\Property(property: 'user_id', type: 'string', example: 'user123'),
                new OA\Property(property: 'check_in', type: 'string', format: 'date', example: '2026-03-15'),
                new OA\Property(property: 'check_out', type: 'string', format: 'date', example: '2026-03-18'),
            ],
            type: 'object'
        )
    )]
    #[OA\Response(
        response: 201,
        description: 'Reservation created successfully',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Reservation created successfully'),
            ],
            type: 'object'
        )
    )]
    #[OA\Response(
        response: 400,
        description: 'Invalid request data',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'error', type: 'string', example: 'Invalid JSON payload'),
            ],
            type: 'object'
        )
    )]
    #[OA\Response(
        response: 404,
        description: 'Hotel or room not found',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'error', type: 'string', example: 'Room not found'),
            ],
            type: 'object'
        )
    )]
    #[OA\Response(
        response: 409,
        description: 'Room not available for the requested period',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'error', type: 'string', example: 'Room is not available for the selected dates'),
            ],
            type: 'object'
        )
    )]
    public function __invoke(Request $request, string $hotelId, ValidatorInterface $validator): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $validatedData = $this->validateRequestData($data, $validator);

        $createReservationCommand = new CreateReservationCommand(
            hotelId: $hotelId,
            roomRequests: $validatedData['rooms'],
            userId: $validatedData['user_id'],
            checkIn: $validatedData['check_in'],
            checkOut: $validatedData['check_out']
        );

        $this->dispatch($createReservationCommand);

        return $this->jsonResponse(['message' => 'Reservation created successfully'], Response::HTTP_CREATED);
    }

    private function validateRequestData(?array $data, ValidatorInterface $validator): array
    {
        $collection = new Collection([
            'rooms' => [
                new NotBlank(),
                new Type('array'),
                new Count(['min' => 1]),
                new All([
                    new Collection([
                        'room_type' => [
                            new NotBlank(),
                            new Choice(['standard', 'deluxe', 'suite', 'junior_suite', 'presidential_suite', 'penthouse']),
                        ],
                        'room_count' => [new NotBlank(), new Type('integer'), new GreaterThan(0)],
                        'guest_count' => [new NotBlank(), new Type('integer'), new GreaterThan(0)],
                    ]),
                ]),
            ],
            'user_id' => [new NotBlank()],
            'check_in' => [new NotBlank(), new Date()],
            'check_out' => [new NotBlank(), new Date()],
        ]);

        $constraintViolationList = $validator->validate($data, $collection);
        if (\count($constraintViolationList) > 0) {
            $errors = [];
            foreach ($constraintViolationList as $violation) {
                $errors[] = $violation->getMessage();
            }
            throw new BadRequestHttpException(json_encode(['errors' => $errors]));
        }

        return $data;
    }
}
