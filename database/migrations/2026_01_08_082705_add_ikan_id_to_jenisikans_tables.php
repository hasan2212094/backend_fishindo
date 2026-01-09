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
        Schema::table('jenisikans', function (Blueprint $table) {
             $table->foreignId('ikan_id')
            ->nullable()
            ->constrained('ikans')
            ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jenisikans_tables', function (Blueprint $table) {
           $table->dropForeign(['ikan_id']);
           $table->dropColumn('ikan_id');
        });
    }
};
