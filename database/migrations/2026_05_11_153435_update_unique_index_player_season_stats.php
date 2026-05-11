<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('player_season_stats', function (Blueprint $table) {
            $table->dropUnique('player_season_stats_player_id_competition_id_unique');

            $table->unique(
                ['player_id', 'team_id', 'competition_id', 'season_id'],
                'player_season_stats_unique_full'
            );
        });
    }

    public function down(): void
    {
        Schema::table('player_season_stats', function (Blueprint $table) {
            $table->dropUnique('player_season_stats_unique_full');

            $table->unique(
                ['player_id', 'competition_id'],
                'player_season_stats_player_id_competition_id_unique'
            );
        });
    }
};