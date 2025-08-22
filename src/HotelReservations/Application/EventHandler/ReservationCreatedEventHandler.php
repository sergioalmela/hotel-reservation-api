<?php

declare(strict_types=1);

namespace App\HotelReservations\Application\EventHandler;

use App\HotelReservations\Domain\Event\ReservationCreatedEvent;
use App\Shared\Domain\Bus\Event\EventHandler;
use Psr\Log\LoggerInterface;

final readonly class ReservationCreatedEventHandler implements EventHandler
{
    public function __construct(
        private LoggerInterface $logger,
    ) {
    }

    public function __invoke(ReservationCreatedEvent $reservationCreatedEvent): void
    {
        $this->logger->info('Reservation created', [
            'reservation_id' => $reservationCreatedEvent->aggregateId(),
            'hotel_id' => $reservationCreatedEvent->hotelId()->value(),
            'user_id' => $reservationCreatedEvent->userId(),
            'room_count' => $reservationCreatedEvent->roomCount(),
            'check_in' => $reservationCreatedEvent->checkIn()->format('Y-m-d'),
            'check_out' => $reservationCreatedEvent->checkOut()->format('Y-m-d'),
        ]);
    }
}
