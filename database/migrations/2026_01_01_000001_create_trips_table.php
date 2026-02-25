<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained('users')->cascadeOnDelete();

            $table->string('from_city');
            $table->string('to_city');
            $table->dateTime('departure_time');

            $table->unsignedInteger('seats_total');
            $table->unsignedInteger('seats_available');

            $table->decimal('price_per_seat', 8, 2)->default(0);

            $table->unsignedInteger('distance_km')->nullable();
            $table->decimal('toll_cost', 8, 2)->default(0);

            $table->unsignedTinyInteger('detour_minutes')->default(0);

            $table->boolean('allow_luggage')->default(true);
            $table->boolean('women_only')->default(false);
            $table->boolean('smoking_allowed')->default(false);
            $table->boolean('pet_allowed')->default(false);

            $table->text('notes')->nullable();

            $table->enum('status', ['open', 'full', 'completed', 'cancelled'])->default('open');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
