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
        Schema::create('fishindos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id_by')->nullable();
            $table->unsignedBigInteger('user_id_to')->nullable();
            $table->unsignedBigInteger('role_by')->nullable()->change();
            $table->unsignedBigInteger('role_to')->nullable()->change();
            $table->string('lokasi');
            $table->string('nelayan');
            $table->decimal('timbangan', 10, 2);
            $table->foreignId('jenisikan_id')->nullable()->constrained('jenisikans')->nullOnDelete();
            $table->date('date')->nullable()->change();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fishindos');
    }
};
