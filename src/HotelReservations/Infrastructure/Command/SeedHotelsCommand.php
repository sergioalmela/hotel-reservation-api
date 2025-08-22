<?php

declare(strict_types=1);

namespace App\HotelReservations\Infrastructure\Command;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'hotel:seed',
    description: 'Clear database and seed with sample hotels and rooms'
)]
final class SeedHotelsCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln('Clearing database and seeding sample hotels...');

        $this->entityManager->createQuery('DELETE FROM App\HotelReservations\Domain\Entity\Reservation')->execute();
        $this->entityManager->createQuery('DELETE FROM App\HotelReservations\Domain\Entity\Room')->execute();
        $this->entityManager->createQuery('DELETE FROM App\HotelReservations\Domain\Entity\Hotel')->execute();

        $sampleHotels = [
            [
                'id' => '03ca0b15-83cc-4f91-87ce-a89010facbb7',
                'name' => 'Grand Hotel Barcelona',
                'city' => 'Barcelona',
                'country' => 'Spain',
                'rooms' => [
                    ['id' => 'e326aef8-b828-4892-930c-a6e76c158496', 'number' => '101', 'type' => 'standard', 'price' => 12000],
                    ['id' => 'e326aef8-b828-4892-930c-a6e76c158497', 'number' => '102', 'type' => 'standard', 'price' => 12000],
                    ['id' => 'e326aef8-b828-4892-930c-a6e76c158498', 'number' => '103', 'type' => 'deluxe', 'price' => 18000],
                    ['id' => 'e326aef8-b828-4892-930c-a6e76c158499', 'number' => '201', 'type' => 'deluxe', 'price' => 18000],
                    ['id' => 'e326aef8-b828-4892-930c-a6e76c15849a', 'number' => '301', 'type' => 'suite', 'price' => 35000],
                ],
            ],
            [
                'id' => '04ca0b15-83cc-4f91-87ce-a89010facbb8',
                'name' => 'Hotel Madrid Palace',
                'city' => 'Madrid',
                'country' => 'Spain',
                'rooms' => [
                    ['id' => 'f326aef8-b828-4892-930c-a6e76c158496', 'number' => '101', 'type' => 'standard', 'price' => 15000],
                    ['id' => 'f326aef8-b828-4892-930c-a6e76c158497', 'number' => '102', 'type' => 'standard', 'price' => 15000],
                    ['id' => 'f326aef8-b828-4892-930c-a6e76c158498', 'number' => '201', 'type' => 'deluxe', 'price' => 22000],
                    ['id' => 'f326aef8-b828-4892-930c-a6e76c158499', 'number' => '301', 'type' => 'presidential_suite', 'price' => 50000],
                ],
            ],
            [
                'id' => '05ca0b15-83cc-4f91-87ce-a89010facbb9',
                'name' => 'Ocean View Resort',
                'city' => 'Valencia',
                'country' => 'Spain',
                'rooms' => [
                    ['id' => 'a326aef8-b828-4892-930c-a6e76c158496', 'number' => '101', 'type' => 'standard', 'price' => 10000],
                    ['id' => 'a326aef8-b828-4892-930c-a6e76c158497', 'number' => '102', 'type' => 'standard', 'price' => 10000],
                    ['id' => 'a326aef8-b828-4892-930c-a6e76c158498', 'number' => '103', 'type' => 'standard', 'price' => 10000],
                    ['id' => 'a326aef8-b828-4892-930c-a6e76c158499', 'number' => '201', 'type' => 'deluxe', 'price' => 16000],
                    ['id' => 'a326aef8-b828-4892-930c-a6e76c15849a', 'number' => '202', 'type' => 'deluxe', 'price' => 16000],
                    ['id' => 'a326aef8-b828-4892-930c-a6e76c15849b', 'number' => '301', 'type' => 'suite', 'price' => 28000],
                    ['id' => 'a326aef8-b828-4892-930c-a6e76c15849c', 'number' => '401', 'type' => 'penthouse', 'price' => 60000],
                ],
            ],
        ];

        $totalRooms = 0;
        foreach ($sampleHotels as $sampleHotel) {
            $this->entityManager->getConnection()->executeStatement(
                'INSERT INTO hotel (id, name, city, country) VALUES (?, ?, ?, ?)',
                [$sampleHotel['id'], $sampleHotel['name'], $sampleHotel['city'], $sampleHotel['country']]
            );

            foreach ($sampleHotel['rooms'] as $roomData) {
                $this->entityManager->getConnection()->executeStatement(
                    'INSERT INTO room (id, hotel_id, number, type, price_per_night) VALUES (?, ?, ?, ?, ?)',
                    [
                        $roomData['id'],
                        $sampleHotel['id'],
                        $roomData['number'],
                        $roomData['type'],
                        $roomData['price'],
                    ]
                );
                ++$totalRooms;
            }
        }

        $this->entityManager->flush();
        $output->writeln(\sprintf('Successfully seeded %d hotels with %d rooms!', \count($sampleHotels), $totalRooms));

        return Command::SUCCESS;
    }
}
