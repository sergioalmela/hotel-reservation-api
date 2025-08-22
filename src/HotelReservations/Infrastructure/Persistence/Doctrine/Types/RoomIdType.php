<?php

declare(strict_types=1);

namespace App\HotelReservations\Infrastructure\Persistence\Doctrine\Types;

use App\HotelReservations\Domain\ValueObject\RoomId;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\StringType;
use Override;

final class RoomIdType extends StringType
{
    public const string NAME = 'room_id';

    #[Override]
    public function getName(): string
    {
        return self::NAME;
    }

    #[Override]
    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?RoomId
    {
        return \is_string($value) ? RoomId::fromPrimitives($value) : null;
    }

    #[Override]
    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): ?string
    {
        return $value instanceof RoomId ? $value->value() : null;
    }

    #[Override]
    public function requiresSQLCommentHint(AbstractPlatform $platform): bool
    {
        return true;
    }
}
