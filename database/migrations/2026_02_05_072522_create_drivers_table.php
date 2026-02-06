<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDriversTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('email')->unique();
            $table->string('mobile')->unique();
            $table->text('address');

            $table->string('aadhar_file'); // image
            $table->string('dl_file');     // image

            $table->string('blood_group');
            $table->integer('age');
            $table->string('nationality');
            $table->string('sex');

            $table->boolean('is_verified')->default(0); // OTP verified?
            $table->enum('status',['pending','approved','rejected'])->default('pending');
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('drivers');
    }
}
