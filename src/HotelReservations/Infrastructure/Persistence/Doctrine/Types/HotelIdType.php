<?php

declare(strict_types=1);

namespace App\HotelReservations\Infrastructure\Persistence\Doctrine\Types;

use App\HotelReservations\Domain\ValueObject\HotelId;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\StringType;
use Override;

final class HotelIdType extends StringType
{
    public const string NAME = 'hotel_id';

    #[Override]
    public function getName(): string
    {
        return self::NAME;
    }

    #[Override]
    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?HotelId
    {
        return \is_string($value) ? HotelId::fromPrimitives($value) : null;
    }

    #[Override]
    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): ?string
    {
        return $value instanceof HotelId ? $value->value() : null;
    }

    #[Override]
    public function requiresSQLCommentHint(AbstractPlatform $platform): bool
    {
        return true;
    }
}
