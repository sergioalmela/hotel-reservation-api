<?php

declare(strict_types=1);

namespace App\Tests\HotelReservations\Application\Command\CreateReservation;

use App\HotelReservations\Application\Command\CreateReservation\CreateReservationCommand;
use App\HotelReservations\Application\Command\CreateReservation\CreateReservationCommandHandler;
use App\HotelReservations\Domain\Entity\Hotel;
use App\HotelReservations\Domain\Event\ReservationCreatedEvent;
use App\HotelReservations\Domain\Exception\HotelNotFoundException;
use App\HotelReservations\Domain\Exception\RoomNotAvailableException;
use App\HotelReservations\Domain\Service\ReservationEligibilityService;
use App\HotelReservations\Domain\Service\RoomAvailabilityValidator;
use App\HotelReservations\Domain\ValueObject\HotelId;
use App\HotelReservations\Domain\ValueObject\MoneyAmount;
use App\HotelReservations\Domain\ValueObject\RoomType;
use App\Tests\HotelReservations\Infrastructure\Testing\Builders\HotelBuilder;
use App\Tests\HotelReservations\Infrastructure\Testing\Doubles\EventBusSpy;
use App\Tests\HotelReservations\Infrastructure\Testing\Doubles\HotelRepositoryFake;
use App\Tests\HotelReservations\Infrastructure\Testing\Doubles\ReservationRepositoryFake;
use App\Tests\HotelReservations\Infrastructure\Testing\Doubles\RoomAvailabilityReadModelSpy;
use App\Tests\HotelReservations\Infrastructure\Testing\Helpers\TestDataHelper;
use PHPUnit\Framework\TestCase;

final class CreateReservationCommandHandlerTest extends TestCase
{
    private HotelRepositoryFake $hotelRepository;
    private ReservationRepositoryFake $reservationRepository;
    private ReservationEligibilityService $reservationEligibilityService;
    private RoomAvailabilityReadModelSpy $roomAvailabilityReadModel;
    private RoomAvailabilityValidator $availabilityValidator;
    private CreateReservationCommandHandler $handler;
    private EventBusSpy $eventBusSpy;

    protected function setUp(): void
    {
        $this->hotelRepository = new HotelRepositoryFake();
        $this->reservationRepository = new ReservationRepositoryFake();
        $this->reservationEligibilityService = new ReservationEligibilityService();
        $this->roomAvailabilityReadModel = new RoomAvailabilityReadModelSpy();
        $this->availabilityValidator = new RoomAvailabilityValidator();
        $this->eventBusSpy = new EventBusSpy();

        $this->handler = new CreateReservationCommandHandler(
            $this->hotelRepository,
            $this->reservationRepository,
            $this->reservationEligibilityService,
            $this->roomAvailabilityReadModel,
            $this->availabilityValidator,
            $this->eventBusSpy
        );
    }

    protected function tearDown(): void
    {
        $this->hotelRepository->clean();
        $this->reservationRepository->clean();
        $this->eventBusSpy->clean();
        $this->roomAvailabilityReadModel->clean();
    }

    public function testShouldThrowHotelNotFoundExceptionWhenHotelDoesNotExist(): void
    {
        $this->expectException(HotelNotFoundException::class);

        $command = new CreateReservationCommand(
            hotelId: HotelId::generate()->value(),
            roomRequests: [
                ['room_type' => 'standard', 'room_count' => 1, 'guest_count' => 2],
            ],
            userId: 'user-123',
            checkIn: TestDataHelper::validCheckInString(),
            checkOut: TestDataHelper::validCheckOutString()
        );

        $this->handler->__invoke($command);
    }

    public function testShouldThrowRoomNotAvailableExceptionWhenHotelHasNoRooms(): void
    {
        $hotel = HotelBuilder::create()->buildWithCustomRooms();
        $this->givenThereIsAHotel($hotel);

        $checkIn = TestDataHelper::validCheckInString('+31 days');
        $checkOut = TestDataHelper::validCheckOutString('+33 days');

        $this->expectException(RoomNotAvailableException::class);

        $command = new CreateReservationCommand(
            hotelId: $hotel->hotelId()->value(),
            roomRequests: [
                ['room_type' => 'standard', 'room_count' => 1, 'guest_count' => 2],
            ],
            userId: 'user-123',
            checkIn: $checkIn,
            checkOut: $checkOut
        );

        $this->handler->__invoke($command);
    }

    public function testShouldThrowRoomNotAvailableExceptionWhenRequestedRoomsAreNotAvailable(): void
    {
        $hotel = HotelBuilder::create()->buildWithCustomRooms();
        $this->givenThereIsAHotel($hotel);

        $room = $hotel->addRoom('101', RoomType::standard(), MoneyAmount::of(15000));
        $this->roomAvailabilityReadModel->add($room);

        $checkIn = TestDataHelper::validCheckInString('+31 days');
        $checkOut = TestDataHelper::validCheckOutString('+33 days');

        $this->expectException(RoomNotAvailableException::class);

        $command = new CreateReservationCommand(
            hotelId: $hotel->hotelId()->value(),
            roomRequests: [
                ['room_type' => 'standard', 'room_count' => 2, 'guest_count' => 2],
            ],
            userId: 'user-123',
            checkIn: $checkIn,
            checkOut: $checkOut
        );

        $this->handler->__invoke($command);
    }

    public function testShouldCreateReservationSuccessfully(): void
    {
        $hotel = HotelBuilder::create()
            ->withHotelName('Test Hotel Barcelona')
            ->buildWithCustomRooms();

        $room = $hotel->addRoom('101', RoomType::standard(), MoneyAmount::of(15000));
        $this->givenThereIsAHotel($hotel);

        $this->roomAvailabilityReadModel->add($room);

        $command = new CreateReservationCommand(
            hotelId: $hotel->hotelId()->value(),
            roomRequests: [
                ['room_type' => 'standard', 'room_count' => 1, 'guest_count' => 2],
            ],
            userId: 'user-123',
            checkIn: TestDataHelper::validCheckInString(),
            checkOut: TestDataHelper::validCheckOutString()
        );

        $this->handler->__invoke($command);

        $this->assertTrue($this->reservationRepository->storeChanged());
        $this->assertCount(1, $this->reservationRepository->stored());

        $storedReservation = $this->reservationRepository->stored()[0];

        self::assertSame($hotel->hotelId()->value(), $storedReservation->hotelId()->value());
        self::assertSame('user-123', $storedReservation->userId());
        self::assertSame(2, $storedReservation->totalGuestCount());
        self::assertSame(TestDataHelper::validCheckInString(), $storedReservation->checkIn()->format('Y-m-d'));
        self::assertSame(TestDataHelper::validCheckOutString(), $storedReservation->checkOut()->format('Y-m-d'));
    }

    public function testShouldDispatchReservationCreatedEventWhenReservationIsCreated(): void
    {
        $hotelId = HotelId::generate();
        $hotel = HotelBuilder::create()
            ->withHotelId($hotelId)
            ->buildWithCustomRooms();

        $room = $hotel->addRoom('101', RoomType::standard(), MoneyAmount::of(15000));
        $this->givenThereIsAHotel($hotel);

        $this->roomAvailabilityReadModel->add($room);

        $checkIn = TestDataHelper::validCheckInString();
        $checkOut = TestDataHelper::validCheckOutString();

        $command = new CreateReservationCommand(
            hotelId: $hotelId->value(),
            roomRequests: [
                ['room_type' => 'standard', 'room_count' => 1, 'guest_count' => 2],
            ],
            userId: 'user-123',
            checkIn: $checkIn,
            checkOut: $checkOut
        );

        $this->handler->__invoke($command);

        $events = $this->eventBusSpy->domainEvents();
        $this->assertCount(1, $events);

        $dispatchedEvent = $events[0];
        $this->assertInstanceOf(ReservationCreatedEvent::class, $dispatchedEvent);
        $this->assertSame('hotel_reservations.reservation.created', $dispatchedEvent->eventType());
        $this->assertSame($dispatchedEvent->payload(), [
            'hotel_id' => $hotelId->value(),
            'room_count' => 1,
            'user_id' => 'user-123',
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'nights' => 2,
        ]);
    }

    private function givenThereIsAHotel(Hotel $hotel): void
    {
        $this->hotelRepository->add($hotel);
    }
}
