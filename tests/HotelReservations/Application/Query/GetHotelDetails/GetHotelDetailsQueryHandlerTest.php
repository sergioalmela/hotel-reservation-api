<?php

declare(strict_types=1);

namespace App\Tests\HotelReservations\Application\Query\GetHotelDetails;

use App\HotelReservations\Application\Query\GetHotelDetails\GetHotelDetailsQuery;
use App\HotelReservations\Application\Query\GetHotelDetails\GetHotelDetailsQueryHandler;
use App\HotelReservations\Domain\Entity\Hotel;
use App\HotelReservations\Domain\Exception\HotelNotFoundException;
use App\HotelReservations\Domain\ValueObject\HotelId;
use App\HotelReservations\Domain\ValueObject\MoneyAmount;
use App\HotelReservations\Domain\ValueObject\RoomType;
use App\Tests\HotelReservations\Infrastructure\Testing\Builders\HotelBuilder;
use App\Tests\HotelReservations\Infrastructure\Testing\Doubles\HotelRepositoryFake;
use PHPUnit\Framework\TestCase;

final class GetHotelDetailsQueryHandlerTest extends TestCase
{
    private HotelRepositoryFake $hotelRepository;
    private GetHotelDetailsQueryHandler $handler;

    protected function setUp(): void
    {
        $this->hotelRepository = new HotelRepositoryFake();
        $this->handler = new GetHotelDetailsQueryHandler($this->hotelRepository);
    }

    protected function tearDown(): void
    {
        $this->hotelRepository->clean();
    }

    public function testShouldThrowHotelNotFoundExceptionWhenHotelDoesNotExist(): void
    {
        $this->expectException(HotelNotFoundException::class);

        $query = new GetHotelDetailsQuery(HotelId::generate()->value());
        $this->handler->__invoke($query);
    }

    public function testGetHotelDetailsSuccessfully(): void
    {
        $hotelId = HotelId::generate();
        $hotelName = 'Grand Hotel Barcelona';
        $hotelCity = 'Barcelona';
        $hotelCountry = 'Spain';

        $hotel = HotelBuilder::create()
            ->withHotelId($hotelId)
            ->withHotelName($hotelName)
            ->withHotelCity($hotelCity)
            ->withHotelCountry($hotelCountry)
            ->buildWithCustomRooms();

        $standardRoomNumber = '101';
        $deluxeRoomNumber = '201';
        $suiteRoomNumber = '301';
        $standardPrice = MoneyAmount::of(15000);
        $deluxePrice = MoneyAmount::of(25000);
        $suitePrice = MoneyAmount::of(45000);

        $hotel->addRoom($standardRoomNumber, RoomType::standard(), $standardPrice);
        $hotel->addRoom($deluxeRoomNumber, RoomType::deluxe(), $deluxePrice);
        $hotel->addRoom($suiteRoomNumber, RoomType::suite(), $suitePrice);

        $this->givenThereIsAHotel($hotel);

        $query = new GetHotelDetailsQuery($hotelId->value());
        $response = $this->handler->__invoke($query);

        $hotelData = $response->toArray();
        self::assertSame($hotelId->value(), $hotelData['hotel_id']);
        self::assertSame($hotelName, $hotelData['name']);
        self::assertSame($hotelCity, $hotelData['city']);
        self::assertSame($hotelCountry, $hotelData['country']);
        self::assertSame(3, $hotelData['total_rooms']);

        self::assertCount(3, $hotelData['rooms']);

        $standardRoom = $hotelData['rooms'][0];
        self::assertSame($standardRoomNumber, $standardRoom['number']);
        self::assertSame(RoomType::standard()->value(), $standardRoom['type']);
        self::assertSame(15000, $standardRoom['price_per_night']);

        $deluxeRoom = $hotelData['rooms'][1];
        self::assertSame($deluxeRoomNumber, $deluxeRoom['number']);
        self::assertSame(RoomType::deluxe()->value(), $deluxeRoom['type']);
        self::assertSame(25000, $deluxeRoom['price_per_night']);

        $suiteRoom = $hotelData['rooms'][2];
        self::assertSame($suiteRoomNumber, $suiteRoom['number']);
        self::assertSame(RoomType::suite()->value(), $suiteRoom['type']);
        self::assertSame(45000, $suiteRoom['price_per_night']);
    }

    private function givenThereIsAHotel(Hotel $hotel): void
    {
        $this->hotelRepository->add($hotel);
    }
}
