<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('CREATE EXTENSION IF NOT EXISTS postgis');

        Schema::create('sport_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->timestamps();
        });

        Schema::create('sumbersari_areas', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('type', 50)->nullable();
            $table->string('city', 100)->default('Jember');
            $table->string('province', 100)->default('Jawa Timur');
            $table->geometry('geom', 'polygon', 4326)->nullable();
            $table->timestamps();
        });

        Schema::create('roads', function (Blueprint $table) {
            $table->id();
            $table->string('full_id', 100)->nullable()->unique();
            $table->string('osm_id', 100)->nullable()->index();
            $table->string('osm_type', 50)->nullable();
            $table->string('name', 150)->nullable()->index();
            $table->string('type', 100)->nullable();
            $table->string('surface', 100)->nullable();
            $table->string('oneway', 20)->nullable();
            $table->text('description')->nullable();
            $table->geometry('geom', 'multilinestring', 4326)->nullable();
            $table->timestamps();
        });

        Schema::create('sport_places', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sport_category_id')
                ->constrained('sport_categories')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('sumbersari_area_id')
                ->nullable()
                ->constrained('sumbersari_areas')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('road_id')
                ->nullable()
                ->constrained('roads')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->string('name');
            $table->text('address');
            $table->text('description')->nullable();
            $table->string('phone', 50)->nullable();
            $table->decimal('rating', 2, 1)->default(0);
            $table->unsignedInteger('review_count')->default(0);
            $table->text('opening_hours')->nullable();
            $table->string('price_range', 100)->nullable();
            $table->text('google_maps_url')->nullable();
            $table->string('image')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->geometry('geom', 'point', 4326)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['latitude', 'longitude']);
            $table->index(['sport_category_id', 'is_active']);
        });

        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('sport_place_id')
                ->constrained('sport_places')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->timestamps();

            $table->unique(['user_id', 'sport_place_id']);
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('sport_place_id')
                ->constrained('sport_places')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->decimal('rating', 2, 1);
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'sport_place_id']);
        });

        Schema::create('user_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->text('geom')->nullable();
            $table->timestamps();
        });

        Schema::create('recommendation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_location_id')
                ->nullable()
                ->constrained('user_locations')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('sport_place_id')
                ->constrained('sport_places')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->decimal('distance_meter', 12, 2)->nullable();
            $table->decimal('distance_score', 10, 4)->nullable();
            $table->decimal('rating_score', 10, 4)->nullable();
            $table->decimal('recommendation_score', 10, 4)->nullable();
            $table->timestamp('searched_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recommendation_logs');
        Schema::dropIfExists('user_locations');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('favorites');
        Schema::dropIfExists('sport_places');
        Schema::dropIfExists('roads');
        Schema::dropIfExists('sumbersari_areas');
        Schema::dropIfExists('sport_categories');
    }
};
