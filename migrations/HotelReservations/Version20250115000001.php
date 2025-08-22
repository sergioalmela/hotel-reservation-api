<?php

declare(strict_types=1);

namespace DoctrineMigrations\HotelReservations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Create hotel_reservations tables: hotels, rooms, and reservations.
 */
final class Version20250115000001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create hotel_reservations tables: hotels with rooms and reservations with business indexes';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE hotel (
            id UUID NOT NULL,
            name VARCHAR(255) NOT NULL,
            city VARCHAR(100) NOT NULL,
            country VARCHAR(100) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY(id)
        )');

        $this->addSql('CREATE TABLE room (
            id UUID NOT NULL,
            hotel_id UUID NOT NULL,
            number VARCHAR(20) NOT NULL,
            type VARCHAR(50) NOT NULL,
            price_per_night INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY(id),
            FOREIGN KEY (hotel_id) REFERENCES hotel(id) ON DELETE CASCADE
        )');

        $this->addSql('CREATE TABLE reservation (
            id UUID NOT NULL,
            hotel_id UUID NOT NULL,
            user_id VARCHAR(100) NOT NULL,
            reservation_period_check_in DATE NOT NULL,
            reservation_period_check_out DATE NOT NULL,
            rooms JSON NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY(id),
            FOREIGN KEY (hotel_id) REFERENCES hotel(id) ON DELETE CASCADE
        )');

        $this->addSql('CREATE INDEX idx_room_hotel_id ON room (hotel_id)');
        $this->addSql('CREATE UNIQUE INDEX idx_room_hotel_number ON room (hotel_id, number)');
        $this->addSql('CREATE INDEX idx_reservation_hotel_user ON reservation (hotel_id, user_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE reservation');
        $this->addSql('DROP TABLE room');
        $this->addSql('DROP TABLE hotel');
    }
}
