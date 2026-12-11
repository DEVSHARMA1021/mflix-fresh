
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->unsignedBigInteger('tmdb_id');
            $table->string('media_type', 10);
            $table->string('title');
            $table->string('poster_path')->nullable();

            $table->timestamps();

            $table->unique(
                ['user_id', 'tmdb_id', 'media_type'],
                'wishlists_user_movie_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};