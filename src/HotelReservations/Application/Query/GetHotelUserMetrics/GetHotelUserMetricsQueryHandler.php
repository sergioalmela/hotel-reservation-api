<?php

declare(strict_types=1);

namespace App\HotelReservations\Application\Query\GetHotelUserMetrics;

use App\HotelReservations\Domain\Entity\Hotel;
use App\HotelReservations\Domain\Exception\HotelNotFoundException;
use App\HotelReservations\Domain\Repository\HotelRepository;
use App\HotelReservations\Domain\ValueObject\HotelId;
use App\Shared\Domain\Bus\Query\QueryHandler;

final readonly class GetHotelUserMetricsQueryHandler implements QueryHandler
{
    public function __construct(
        private HotelRepository $hotelRepository,
        private HotelUserMetricsReadModel $hotelUserMetricsReadModel,
    ) {
    }

    public function __invoke(GetHotelUserMetricsQuery $getHotelUserMetricsQuery): GetHotelUserMetricsResponse
    {
        $hotelId = HotelId::of($getHotelUserMetricsQuery->hotelId);
        $hotel = $this->hotelRepository->findById($hotelId);

        if (!$hotel instanceof Hotel) {
            throw new HotelNotFoundException($getHotelUserMetricsQuery->hotelId);
        }

        $metricsData = $this->hotelUserMetricsReadModel->getMetricsForHotel($getHotelUserMetricsQuery->hotelId);

        return new GetHotelUserMetricsResponse(
            hotelId: $metricsData->hotelId,
            uniqueUsersCount: $metricsData->uniqueUsersCount,
            generatedAt: $metricsData->generatedAt,
        );
    }
}
