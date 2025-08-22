<?php

declare(strict_types=1);

namespace App\Tests\Shared\Domain\Entity;

use App\HotelReservations\Domain\ValueObject\HotelId;
use App\Shared\Domain\Exception\InvalidUuidError;
use PHPUnit\Framework\TestCase;

final class UuidTest extends TestCase
{
    public function testGenerateCreatesUniqueUuids(): void
    {
        $uuid1 = HotelId::generate();
        $uuid2 = HotelId::generate();

        self::assertNotSame($uuid1->value(), $uuid2->value());
    }

    public function testOfCreatesUuidFromValidString(): void
    {
        $validUuid = '550e8400-e29b-41d4-a716-446655440000';

        $uuid = HotelId::of($validUuid);

        self::assertSame($validUuid, $uuid->value());
    }

    public function testOfThrowsExceptionForInvalidUuid(): void
    {
        $this->expectException(InvalidUuidError::class);

        HotelId::of('invalid-uuid');
    }

    public function testToStringReturnsUuidValue(): void
    {
        $validUuid = '550e8400-e29b-41d4-a716-446655440000';
        $uuid = HotelId::of($validUuid);

        self::assertSame($validUuid, (string) $uuid);
    }

    public function testEqualsReturnsTrueForSameUuid(): void
    {
        $validUuid = '550e8400-e29b-41d4-a716-446655440000';
        $uuid1 = HotelId::of($validUuid);
        $uuid2 = HotelId::of($validUuid);

        self::assertTrue($uuid1->equals($uuid2));
    }

    public function testEqualsReturnsFalseForDifferentUuid(): void
    {
        $uuid1 = HotelId::of('550e8400-e29b-41d4-a716-446655440000');
        $uuid2 = HotelId::of('550e8400-e29b-41d4-a716-446655440001');

        self::assertFalse($uuid1->equals($uuid2));
    }
}
