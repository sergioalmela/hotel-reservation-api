<?php

declare(strict_types=1);

namespace App\Tests\HotelReservations\Infrastructure\Testing\Builders;

use App\HotelReservations\Application\Query\GetHotelUserMetrics\HotelUserMetricsData;
use App\HotelReservations\Domain\ValueObject\HotelId;
use DateTimeImmutable;

final class HotelUserMetricsDataBuilder
{
    private string $hotelId;
    private int $uniqueUsersCount;
    private string $generatedAt;

    private function __construct()
    {
        $this->hotelId = HotelId::generate()->value();
        $this->uniqueUsersCount = 5;
        $this->generatedAt = (new DateTimeImmutable())->format('c');
    }

    public static function create(): self
    {
        return new self();
    }

    public function withHotelId(string $hotelId): self
    {
        $this->hotelId = $hotelId;

        return $this;
    }

    public function withUniqueUsersCount(int $uniqueUsersCount): self
    {
        $this->uniqueUsersCount = $uniqueUsersCount;

        return $this;
    }

    public function withGeneratedAt(string $generatedAt): self
    {
        $this->generatedAt = $generatedAt;

        return $this;
    }

    public function build(): HotelUserMetricsData
    {
        return new HotelUserMetricsData(
            $this->hotelId,
            $this->uniqueUsersCount,
            $this->generatedAt
        );
    }
}
