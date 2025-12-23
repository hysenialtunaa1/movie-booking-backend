<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('movies', function (Blueprint $table) {
            // duration_minutes
            if (!Schema::hasColumn('movies', 'duration_minutes')) {
                $table->integer('duration_minutes')->after('description');
            }

            // rating
            if (!Schema::hasColumn('movies', 'rating')) {
                $table->decimal('rating', 3, 1)->nullable()->after('release_date'); // 0.0 - 10.0
            }

            // price
            if (!Schema::hasColumn('movies', 'price')) {
                $table->decimal('price', 10, 2)->default(0)->after('rating');
            }

            // poster fields
            if (!Schema::hasColumn('movies', 'poster_path')) {
                $table->string('poster_path')->nullable()->after('price');
            }
            if (!Schema::hasColumn('movies', 'poster_url')) {
                $table->string('poster_url')->nullable()->after('poster_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('movies', function (Blueprint $table) {
            // mos i fshi automatikisht në down (e lëmë safe)
        });
    }
};
