<?php

declare(strict_types=1);

namespace App\Tests\HotelReservations\Application\Query\GetHotelUserMetrics;

use App\HotelReservations\Application\Query\GetHotelUserMetrics\GetHotelUserMetricsQuery;
use App\HotelReservations\Application\Query\GetHotelUserMetrics\GetHotelUserMetricsQueryHandler;
use App\HotelReservations\Application\Query\GetHotelUserMetrics\HotelUserMetricsData;
use App\HotelReservations\Domain\Entity\Hotel;
use App\HotelReservations\Domain\Exception\HotelNotFoundException;
use App\HotelReservations\Domain\ValueObject\HotelId;
use App\Tests\HotelReservations\Infrastructure\Testing\Builders\HotelBuilder;
use App\Tests\HotelReservations\Infrastructure\Testing\Builders\HotelUserMetricsDataBuilder;
use App\Tests\HotelReservations\Infrastructure\Testing\Doubles\HotelRepositoryFake;
use App\Tests\HotelReservations\Infrastructure\Testing\Doubles\HotelUserMetricsReadModelSpy;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class GetHotelUserMetricsQueryHandlerTest extends TestCase
{
    private HotelRepositoryFake $hotelRepository;
    private HotelUserMetricsReadModelSpy $hotelUserMetricsReadModel;
    private GetHotelUserMetricsQueryHandler $handler;

    protected function setUp(): void
    {
        $this->hotelRepository = new HotelRepositoryFake();
        $this->hotelUserMetricsReadModel = new HotelUserMetricsReadModelSpy();
        $this->handler = new GetHotelUserMetricsQueryHandler(
            $this->hotelRepository,
            $this->hotelUserMetricsReadModel
        );
    }

    protected function tearDown(): void
    {
        $this->hotelRepository->clean();
        $this->hotelUserMetricsReadModel->clean();
    }

    public function testShouldThrowHotelNotFoundExceptionWhenHotelDoesNotExist(): void
    {
        $this->expectException(HotelNotFoundException::class);

        $query = new GetHotelUserMetricsQuery(HotelId::generate()->value());
        $this->handler->__invoke($query);
    }

    public function testGetHotelUserMetricsSuccessfully(): void
    {
        $hotelId = HotelId::generate();
        $expectedUniqueUsers = 5;
        $generatedAt = new DateTimeImmutable();

        $hotel = HotelBuilder::create()
            ->withHotelId($hotelId)
            ->build();

        $metricsData = HotelUserMetricsDataBuilder::create()
            ->withHotelId($hotelId->value())
            ->withUniqueUsersCount($expectedUniqueUsers)
            ->withGeneratedAt($generatedAt->format('c'))
            ->build();

        $this->givenThereIsAHotel($hotel);
        $this->givenHotelHasMetrics($metricsData);

        $query = new GetHotelUserMetricsQuery($hotelId->value());
        $result = $this->handler->__invoke($query);

        self::assertSame($hotelId->value(), $result->hotelId);
        self::assertSame($expectedUniqueUsers, $result->uniqueUsersCount);
        self::assertSame($generatedAt->format('c'), $result->generatedAt);
    }

    private function givenThereIsAHotel(Hotel $hotel): void
    {
        $this->hotelRepository->add($hotel);
    }

    private function givenHotelHasMetrics(HotelUserMetricsData $metricsData): void
    {
        $this->hotelUserMetricsReadModel->add($metricsData);
    }
}
