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
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->string('thestatsapi_id')->unique();

            $table->foreignId('team_id')->nullable()
                ->constrained()->nullOnDelete();

            $table->string('name');
            $table->string('firstname')->nullable();
            $table->string('lastname')->nullable();

            $table->string('position')->nullable();
            $table->string('nationality')->nullable();

            $table->date('birthdate')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
