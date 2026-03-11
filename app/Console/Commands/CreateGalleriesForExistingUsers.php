<?php

namespace App\Console\Commands;

use App\Models\Gallery;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CreateGalleriesForExistingUsers extends Command
{
    protected $signature = 'galleries:create-for-existing-users {--title= : Default gallery title} {--caption= : Default gallery caption}';
    protected $description = 'Create default galleries for users who don\'t have any galleries yet';

    public function handle()
    {
        $title = $this->option('title') ?: 'My Gallery';
        $caption = $this->option('caption') ?: 'Welcome to your personal photo gallery!';

        // Use a query builder for efficiency
        $query = User::whereDoesntHave('galleries');
        $count = $query->count();

        if ($count === 0) {
            $this->info('All users already have galleries!');
            return;
        }

        $this->info("Creating galleries for {$count} users...");
        $progressBar = $this->output->createProgressBar($count);

        // Process in chunks to maintain low memory usage
        $query->chunk(100, function ($users) use ($title, $caption, $progressBar) {
            $data = $users->map(function ($user) use ($title, $caption) {
                return [
                    'user_id'    => $user->id,
                    'title'      => $title,
                    'caption'    => $caption,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            })->toArray();

            Gallery::insert($data);
            $progressBar->advance($users->count());
        });

        $progressBar->finish();
        $this->newLine();
        $this->info('Galleries created successfully!');
    }
}
