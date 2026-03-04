<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    /**
     * The attributes that are mass assignable.
     * * These match the columns created in the migration:
     * title, image_url, and caption.
     */
   protected $fillable = ['title', 'image_url', 'caption']; 
}
