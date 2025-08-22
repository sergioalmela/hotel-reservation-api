<?php

declare(strict_types=1);

namespace App\HotelReservations\Application\Command\CreateReservation;

use App\HotelReservations\Application\Query\CheckRoomAvailability\RoomAvailabilityReadModel;
use App\HotelReservations\Domain\Entity\Hotel;
use App\HotelReservations\Domain\Entity\Reservation;
use App\HotelReservations\Domain\Exception\HotelNotFoundException;
use App\HotelReservations\Domain\Repository\HotelRepository;
use App\HotelReservations\Domain\Repository\ReservationRepository;
use App\HotelReservations\Domain\Service\ReservationEligibilityService;
use App\HotelReservations\Domain\Service\RoomAvailabilityValidator;
use App\HotelReservations\Domain\ValueObject\HotelId;
use App\HotelReservations\Domain\ValueObject\ReservationItem;
use App\HotelReservations\Domain\ValueObject\ReservationPeriod;
use App\HotelReservations\Domain\ValueObject\RoomType;
use App\Shared\Domain\Bus\Command\CommandHandler;
use App\Shared\Domain\Bus\Event\EventBus;
use DateTimeImmutable;

final readonly class CreateReservationCommandHandler implements CommandHandler
{
    public function __construct(
        private HotelRepository $hotelRepository,
        private ReservationRepository $reservationRepository,
        private ReservationEligibilityService $reservationEligibilityService,
        private RoomAvailabilityReadModel $roomAvailabilityReadModel,
        private RoomAvailabilityValidator $roomAvailabilityValidator,
        private EventBus $eventBus,
    ) {
    }

    public function __invoke(CreateReservationCommand $createReservationCommand): void
    {
        $hotelId = HotelId::of($createReservationCommand->hotelId);
        $hotel = $this->hotelRepository->findById($hotelId);

        if (!$hotel instanceof Hotel) {
            throw new HotelNotFoundException($createReservationCommand->hotelId);
        }

        $reservationPeriod = ReservationPeriod::of(
            new DateTimeImmutable($createReservationCommand->checkIn),
            new DateTimeImmutable($createReservationCommand->checkOut)
        );

        $reservationItems = array_map(
            fn (array $requestData): ReservationItem => ReservationItem::of(
                RoomType::of($requestData['room_type']),
                $requestData['room_count'],
                $requestData['guest_count']
            ),
            $createReservationCommand->roomRequests
        );

        $this->reservationEligibilityService->validateRoom(
            $reservationItems,
            $reservationPeriod
        );

        $availableRooms = $this->roomAvailabilityReadModel->findAvailableRoomsByTypes(
            $hotel->hotelId(),
            $reservationItems,
            $reservationPeriod
        );

        $reservationRooms = $this->roomAvailabilityValidator->validateAndAssignRooms(
            $reservationItems,
            $availableRooms
        );

        $reservation = Reservation::create(
            $hotelId,
            $createReservationCommand->userId,
            $reservationPeriod,
            $reservationRooms
        );

        $this->reservationRepository->save($reservation);
        $this->publishDomainEvents($reservation);
    }

    private function publishDomainEvents(Reservation $reservation): void
    {
        $events = $reservation->releaseEvents();

        foreach ($events as $event) {
            $this->eventBus->publish($event);
        }
    }
}
