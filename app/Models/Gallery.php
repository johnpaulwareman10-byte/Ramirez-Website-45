<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder; // Ensure this is imported

class Gallery extends Model
{
    use HasFactory;

    protected $table = 'galleries';

    protected $fillable = [
        'user_id',
        'title',
        'caption',
        'image_url',
    ];

    /**
     * Scope a query to only include galleries that match the filter.
     */
    public function scopeFilter(Builder $query, array $filters): void
    {
     {
    // Existing search filter
    $query->when($filters['search'] ?? null, function ($query, $search) {
        $query->where('title', 'like', '%' . $search . '%');
    });

    // New date filter
    $query->when($filters['created_at'] ?? null, function ($query, $date) {
        $query->whereDate('created_at', '>=', $date);
    });
}
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }
}