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
    Schema::table('movies', function (Blueprint $table) {
        if (!Schema::hasColumn('movies', 'price')) {
            $table->decimal('price', 8, 2)->default(0)->after('release_date');
        }
        if (!Schema::hasColumn('movies', 'poster_url')) {
            $table->string('poster_url')->nullable()->after('price');
        }
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movies', function (Blueprint $table) {
            //
        });
    }
};
