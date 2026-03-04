<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Adding the Ramirez Family entries
        Gallery::create([
            'title' => 'Family Reunion 2024',
            'image_path' => 'photos/sample1.jpg',
            'caption' => 'A wonderful day at the park with the whole Ramirez family.'
        ]);

        Gallery::create([
            'title' => 'Beach Trip',
            'image_path' => 'photos/sample2.jpg',
            'caption' => 'Summer vibes and sandcastles in Batangas.'
        ]);

        Gallery::create([
            'title' => 'Graduation Day',
            'image_path' => 'photos/sample3.jpg',
            'caption' => 'Celebrating the big milestone!'
        ]);
        
        // Optional: Keeping a generic sample for testing
        Gallery::create([
            'title' => 'Sample Photo',
            'image_path' => 'photos/sample.jpg',
            'caption' => 'Generic sample entry for layout testing.'
        ]);
    }
}