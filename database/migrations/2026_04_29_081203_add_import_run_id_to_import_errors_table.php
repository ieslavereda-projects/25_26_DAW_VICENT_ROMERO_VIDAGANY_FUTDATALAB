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
        Schema::table('import_errors', function (Blueprint $table) {
            $table->foreignId('import_run_id')
                ->nullable()
                ->after('id')
                ->constrained()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('import_errors', function (Blueprint $table) {
            $table->dropForeign(['import_run_id']);
            $table->dropColumn('import_run_id');
        });
    }


};
