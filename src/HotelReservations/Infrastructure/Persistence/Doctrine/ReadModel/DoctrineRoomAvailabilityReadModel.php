<?php

declare(strict_types=1);

namespace App\HotelReservations\Infrastructure\Persistence\Doctrine\ReadModel;

use App\HotelReservations\Application\Query\CheckRoomAvailability\RoomAvailabilityReadModel;
use App\HotelReservations\Domain\Entity\Room;
use App\HotelReservations\Domain\ValueObject\HotelId;
use App\HotelReservations\Domain\ValueObject\ReservationItem;
use App\HotelReservations\Domain\ValueObject\ReservationPeriod;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineRoomAvailabilityReadModel implements RoomAvailabilityReadModel
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * @param ReservationItem[] $reservationItems
     *
     * @return Room[]
     */
    public function findAvailableRoomsByTypes(
        HotelId $hotelId,
        array $reservationItems,
        ReservationPeriod $reservationPeriod,
    ): array {
        if ([] === $reservationItems) {
            return [];
        }

        $roomTypes = array_map(
            fn (ReservationItem $reservationItem): string => $reservationItem->roomType()->value(),
            $reservationItems
        );

        $placeholders = str_repeat('?,', \count($roomTypes) - 1).'?';

        $sql = "
            SELECT r.* FROM room r
            WHERE r.hotel_id = ?
            AND r.type IN ($placeholders)
            AND r.id NOT IN (
                SELECT DISTINCT (room_item->>'roomId')::uuid
                FROM reservation res
                CROSS JOIN LATERAL json_array_elements(res.rooms::json) AS room_item
                WHERE res.hotel_id = ?
                AND res.reservation_period_check_in < ?
                AND res.reservation_period_check_out > ?
            )
            ORDER BY r.type, r.id
        ";

        $params = [
            $hotelId->value(),
            ...$roomTypes,
            $hotelId->value(),
            $reservationPeriod->checkOut()->format('Y-m-d'),
            $reservationPeriod->checkIn()->format('Y-m-d'),
        ];

        $statement = $this->entityManager->getConnection()->prepare($sql);
        $roomData = $statement->executeQuery($params)->fetchAllAssociative();

        $rooms = [];
        foreach ($roomData as $data) {
            $rooms[] = Room::fromPrimitives(
                $data['id'],
                $data['hotel_id'],
                $data['number'],
                $data['type'],
                (int) $data['price_per_night']
            );
        }

        return $rooms;
    }
}
