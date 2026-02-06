<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRidesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Schema::create('rides', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });
        Schema::create('rides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('passenger_id');
            $table->foreignId('driver_id')->nullable();
            $table->decimal('pickup_lat', 10, 7);
            $table->decimal('pickup_lng', 10, 7);
            $table->decimal('dest_lat', 10, 7);
            $table->decimal('dest_lng', 10, 7);
            $table->string('pickup_address')->nullable();
            $table->string('dest_address')->nullable();
            $table->decimal('distance_km', 8, 2)->nullable();
            $table->decimal('fare_amount', 8, 2)->nullable();
            $table->enum('status', [
                'pending',
                'approved',
                'assigned',
                'confirmed',
                'completed',
                'cancelled'
            ])->default('pending');
            $table->boolean('passenger_completed')->default(false);
            $table->boolean('driver_completed')->default(false);
            $table->timestamps();
            $table->enum('ride_status', [
            'created',
            'assigned',
            'confirmed',
            'ongoing',
            'completed',
            'cancelled'
        ])->default('created');

        $table->enum('payment_status', [
            'unpaid',
            'paid',
            'failed',
            'refunded'
        ])->default('unpaid');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rides');
    }
}
