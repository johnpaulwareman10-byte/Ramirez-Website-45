<?php

namespace Tests\Feature;

use App\Models\Photo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_photo()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/photos', [
            'title' => 'Test Photo',
            'description' => 'A test photo',
            'image' => null, // Optional
        ]);

        $response->assertRedirectToRoute('photos.index');
        $this->assertDatabaseHas('photos', [
            'title' => 'Test Photo',
            'user_id' => $user->id,
        ]);
    }

    public function test_user_can_update_own_photo()
    {
        $user = User::factory()->create();
        $photo = Photo::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->patch("/photos/{$photo->id}", [
            'title' => 'Updated Title',
            'description' => 'Updated description',
        ]);

        $response->assertRedirect("/photos/{$photo->id}");
        $this->assertDatabaseHas('photos', [
            'id' => $photo->id,
            'title' => 'Updated Title',
        ]);
    }

    public function test_user_cannot_update_others_photo()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $photo = Photo::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user)->patch("/photos/{$photo->id}", [
            'title' => 'Hacked Title',
        ]);

        $response->assertForbidden();
    }

    public function test_user_can_delete_own_photo()
    {
        $user = User::factory()->create();
        $photo = Photo::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->delete("/photos/{$photo->id}");

        $response->assertRedirectToRoute('photos.index');
        $this->assertDatabaseMissing('photos', ['id' => $photo->id]);
    }
}