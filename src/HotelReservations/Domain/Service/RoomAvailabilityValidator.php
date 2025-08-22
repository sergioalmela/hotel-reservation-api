<?php

declare(strict_types=1);

namespace App\HotelReservations\Domain\Service;

use App\HotelReservations\Domain\Entity\Room;
use App\HotelReservations\Domain\Exception\RoomNotAvailableException;
use App\HotelReservations\Domain\ValueObject\ReservationItem;
use App\HotelReservations\Domain\ValueObject\ReservationRoom;

final readonly class RoomAvailabilityValidator
{
    /**
     * @param ReservationItem[] $reservationItems
     * @param Room[]            $availableRooms
     *
     * @throws RoomNotAvailableException
     *
     * @return ReservationRoom[]
     */
    public function validateAndAssignRooms(
        array $reservationItems,
        array $availableRooms,
    ): array {
        $roomsByType = $this->groupRoomsByType($availableRooms);

        $assignedReservationRooms = [];

        foreach ($reservationItems as $reservationItem) {
            $roomType = $reservationItem->roomType();
            $availableRoomsForType = $roomsByType[$roomType->value()] ?? [];

            if (\count($availableRoomsForType) < $reservationItem->roomCount()) {
                throw new RoomNotAvailableException(\sprintf('Not enough rooms available. Requested: %d %s rooms, Available: %d', $reservationItem->roomCount(), $roomType->value(), \count($availableRoomsForType)));
            }

            $roomsToAssign = \array_slice($availableRoomsForType, 0, $reservationItem->roomCount());

            foreach ($roomsToAssign as $roomToAssign) {
                if (!$roomToAssign->canAccommodate($reservationItem->guestCount())) {
                    throw new RoomNotAvailableException(\sprintf('Room %s cannot accommodate %d guests', $roomToAssign->number(), $reservationItem->guestCount()));
                }

                $assignedReservationRooms[] = ReservationRoom::of(
                    $roomToAssign->roomId(),
                    $roomToAssign->type(),
                    $reservationItem->guestCount(),
                    $roomToAssign->pricePerNight()
                );
            }

            $roomsByType[$roomType->value()] = \array_slice($availableRoomsForType, $reservationItem->roomCount());
        }

        return $assignedReservationRooms;
    }

    /**
     * @param Room[] $rooms
     *
     * @return array<string, Room[]>
     */
    private function groupRoomsByType(array $rooms): array
    {
        $grouped = [];

        foreach ($rooms as $room) {
            $type = $room->type()->value();
            if (!isset($grouped[$type])) {
                $grouped[$type] = [];
            }
            $grouped[$type][] = $room;
        }

        return $grouped;
    }
}
