<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users');
            $table->foreignId('traveler_id')->nullable()->constrained('users');
            $table->string('package_type');
            $table->text('package_description');
            $table->decimal('weight_kg', 8, 2);
            $table->json('package_images')->nullable();
            $table->string('pickup_location');
            $table->string('delivery_location');
            $table->date('shipping_date');
            $table->enum('status', ['pending', 'accepted', 'in_transit', 'delivered', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
