<?php

declare(strict_types=1);

namespace App\HotelReservations\Infrastructure\Persistence\Doctrine\ReadModel;

use App\HotelReservations\Application\Query\GetHotelUserMetrics\HotelUserMetricsData;
use App\HotelReservations\Application\Query\GetHotelUserMetrics\HotelUserMetricsReadModel;
use App\Shared\Infrastructure\Persistence\Doctrine\Repository\DoctrineRepository;
use DateTimeImmutable;

final class DoctrineHotelUserMetricsReadModel extends DoctrineRepository implements HotelUserMetricsReadModel
{
    public function getMetricsForHotel(string $hotelId): HotelUserMetricsData
    {
        $uniqueUsers = $this->entityManager()
            ->getConnection()
            ->fetchOne('SELECT COUNT(DISTINCT user_id) FROM reservation WHERE hotel_id = ?', [$hotelId]);

        return new HotelUserMetricsData(
            hotelId: $hotelId,
            uniqueUsersCount: (int) $uniqueUsers,
            generatedAt: new DateTimeImmutable()->format('Y-m-d\TH:i:s\Z')
        );
    }
}
