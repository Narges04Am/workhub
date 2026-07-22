<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('space_id')->constrained()->onDelete('cascade');
        $table->enum('booking_type', ['hourly', 'daily', 'monthly']);
        $table->dateTime('start_datetime');
        $table->dateTime('end_datetime');
        $table->decimal('total_price', 10, 2);
        $table->enum('status', ['pending', 'paid', 'cancelled'])->default('pending');
        $table->string('order_group', 100)->nullable();
        $table->timestamps();
    });
}

    public function down()
    {
        Schema::dropIfExists('bookings');
    }
    

};
