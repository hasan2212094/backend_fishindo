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
        Schema::table('fishindos', function (Blueprint $table) {
             if (Schema::hasColumn('fishindos', 'ikan_id')) {
                $table->dropForeign(['ikan_id']);
                $table->dropColumn('ikan_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fishindos', function (Blueprint $table) {
            $table->foreignId('ikan_id')
                ->nullable()
                ->after('jenisikan_id')
                ->constrained('ikans')
                ->nullOnDelete();
        });
    }
};
