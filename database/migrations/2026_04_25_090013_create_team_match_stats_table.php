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
        Schema::create('team_match_stats', function (Blueprint $table) {
            $table->id();

            $table->foreignId('match_id')->constrained()->cascadeOnDelete();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();

            $table->decimal('possession', 5, 2)->nullable();
            $table->integer('shots')->nullable();
            $table->integer('shots_on_target')->nullable();
            $table->integer('corners')->nullable();
            $table->integer('fouls')->nullable();
            $table->integer('yellow_cards')->nullable();
            $table->integer('red_cards')->nullable();

            $table->json('raw_stats')->nullable();

            $table->timestamps();

            $table->unique(['match_id', 'team_id']);
        });;
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_match_stats');
    }
};
