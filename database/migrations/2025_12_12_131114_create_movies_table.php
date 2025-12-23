<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('description')->nullable();
        $table->unsignedSmallInteger('duration_minutes')->default(90);
        $table->date('release_date')->nullable();
        $table->string('poster_url')->nullable();
        $table->decimal('rating', 2, 1)->nullable(); // p.sh 8.5
        $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
