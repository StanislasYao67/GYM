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
        Schema::create('bookings', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->foreignId('bookable_id'); // equipment_id ou class_id
    $table->string('bookable_type'); // 'App\Models\Equipment' ou 'App\Models\GymClass'
    $table->datetime('start_time');
    $table->datetime('end_time');
    $table->enum('status', ['pending', 'confirmed', 'cancelled']);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
