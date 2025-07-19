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
            $table->foreignId('traveler_id')->constrained('users');
            $table->string('departure_country');
            $table->string('arrival_country');
            $table->date('arrival_date');
            $table->decimal('available_weight_kg', 8, 2);
            $table->string('ticket_path');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
