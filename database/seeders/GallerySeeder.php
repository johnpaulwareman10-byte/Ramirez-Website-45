<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;
use App\Models\User;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all users
        $users = User::all();

        if ($users->isEmpty()) {
            $this->command->info('No users found. Please create users first.');
            return;
        }

        // Sample galleries for each user
        $sampleGalleries = [
            [
                'title' => 'Family Reunion 2024',
                'image_url' => 'photos/sample1.jpg',
                'caption' => 'A wonderful day at the park with the whole Ramirez family.'
            ],
            [
                'title' => 'Beach Trip',
                'image_url' => 'photos/sample2.jpg',
                'caption' => 'Summer vibes and sandcastles in Batangas.'
            ],
            [
                'title' => 'Graduation Day',
                'image_url' => 'photos/sample3.jpg',
                'caption' => 'Celebrating the big milestone!'
            ],
            [
                'title' => 'My First Upload',
                'image_url' => null,
                'caption' => 'Welcome to your personal photo gallery!'
            ]
        ];

        // Create galleries for each user
        foreach ($users as $user) {
            // Create 1-3 random galleries per user
            $galleriesToCreate = array_slice($sampleGalleries, 0, rand(1, 3));

            foreach ($galleriesToCreate as $galleryData) {
                Gallery::create([
                    'user_id' => $user->id,
                    'title' => $galleryData['title'],
                    'caption' => $galleryData['caption'],
                    'image_url' => $galleryData['image_url'],
                ]);
            }
        }

        $this->command->info('Galleries seeded successfully for all users!');
    }
}