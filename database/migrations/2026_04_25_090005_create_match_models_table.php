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
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->string('thestatsapi_id')->unique();

            $table->foreignId('competition_id')->nullable()
                ->constrained()->nullOnDelete();

            $table->foreignId('season_id')->nullable()
                ->constrained()->nullOnDelete();

            $table->foreignId('home_team_id')->nullable()
                ->constrained('teams')->nullOnDelete();

            $table->foreignId('away_team_id')->nullable()
                ->constrained('teams')->nullOnDelete();

            $table->dateTime('kickoff_at')->nullable();
            $table->string('status')->nullable();

            $table->unsignedSmallInteger('home_score')->nullable();
            $table->unsignedSmallInteger('away_score')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('match_models');
    }
};
