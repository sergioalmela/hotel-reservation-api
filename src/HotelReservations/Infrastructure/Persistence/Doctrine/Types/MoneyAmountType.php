<?php

declare(strict_types=1);

namespace App\HotelReservations\Infrastructure\Persistence\Doctrine\Types;

use App\HotelReservations\Domain\ValueObject\MoneyAmount;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\IntegerType;
use Override;

final class MoneyAmountType extends IntegerType
{
    public const string NAME = 'money_amount';

    #[Override]
    public function getName(): string
    {
        return self::NAME;
    }

    #[Override]
    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?MoneyAmount
    {
        return is_numeric($value) ? MoneyAmount::fromPrimitives((int) $value) : null;
    }

    #[Override]
    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): ?int
    {
        return $value instanceof MoneyAmount ? $value->value() : null;
    }

    #[Override]
    public function requiresSQLCommentHint(AbstractPlatform $platform): bool
    {
        return true;
    }
}
