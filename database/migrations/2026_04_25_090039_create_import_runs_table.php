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
            Schema::create('import_runs', function (Blueprint $table) {
                $table->id();
                $table->string('type');
                $table->string('status')->default('running');

                $table->integer('processed')->default(0);
                $table->integer('created')->default(0);
                $table->integer('updated')->default(0);
                $table->integer('errors')->default(0);

                $table->timestamp('started_at');
                $table->timestamp('finished_at')->nullable();

                $table->text('message')->nullable();
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('import_runs');
    }
};
