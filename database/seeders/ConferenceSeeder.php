<?php

namespace Database\Seeders;

use App\Models\Conference;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ConferenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $conferences = [
            [
                'title' => 'Skaitmeninių technologijų konferencija',
                'description' => 'Susitikimas apie naujausias skaitmenines technologijas ir jų taikymą.',
                'date' => '2027-03-15',
                'address' => 'Vilnius, Lietuva',
            ],
            [
                'title' => 'Ateities interneto forumas',
                'description' => 'Pranešimai ir diskusijos apie šiuolaikinio interneto kūrimą.',
                'date' => '2027-05-20',
                'address' => 'Kaunas, Lietuva',
            ],
            [
                'title' => 'Programavimo praktikų diena',
                'description' => 'Praktinis renginys apie švarų kodą ir komandinį darbą.',
                'date' => '2027-09-10',
                'address' => 'Klaipėda, Lietuva',
            ],
        ];

        foreach ($conferences as $conference) {
            Conference::query()->firstOrCreate(
                ['title' => $conference['title']],
                $conference,
            );
        }
    }
}
