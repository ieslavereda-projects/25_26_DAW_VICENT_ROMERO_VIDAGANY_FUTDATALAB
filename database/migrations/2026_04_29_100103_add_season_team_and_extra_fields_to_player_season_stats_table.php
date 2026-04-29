<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('player_season_stats', function (Blueprint $table) {
            $table->integer('shots')->nullable()->after('minutes');
            $table->integer('passes')->nullable()->after('shots');
            $table->decimal('average_rating', 4, 2)->nullable()->after('passes');
        });
    }

    public function down(): void
    {
        Schema::table('player_season_stats', function (Blueprint $table) {
            $table->dropColumn([
                'shots',
                'passes',
                'average_rating',
            ]);
        });
    }
};