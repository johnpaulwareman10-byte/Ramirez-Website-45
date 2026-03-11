<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            // Use constrained() to enforce referential integrity
            // cascadeOnDelete() ensures galleries disappear if the user is deleted
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            // Indexing 'title' makes searching/sorting much faster as your DB grows
            $table->string('title')->index();
            $table->text('description')->nullable();
            
            // Adding a 'slug' is a great practice for SEO-friendly URLs
            $table->string('slug')->unique();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};