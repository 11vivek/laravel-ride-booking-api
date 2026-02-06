<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('ride_id')->nullable();

            // Payment details
            $table->string('transaction_id')->nullable(); // gateway txn id
            $table->string('method')->nullable(); // cash, card, upi
            $table->decimal('amount', 10, 2);
            $table->string('currency', 10)->default('INR');

            // Status
            $table->enum('status', ['pending', 'success', 'failed'])->default('pending');

            $table->timestamps();
            $table->json('payload')->nullable();
            // Foreign keys
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('ride_id')->references('id')->on('rides')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('payments');
    }
};
?>