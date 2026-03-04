<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// Import the Gallery model so the relationship can find it
use App\Models\Gallery; 

// ... existing imports

class User extends Authenticatable
{
    // ... HasFactory, Notifiable, $fillable, $hidden ...

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'created_at' => 'datetime', // Added this line
        ];
    }

    /**
     * Get the gallery photos for the user.
     */
    public function photos(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }
}