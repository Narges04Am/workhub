<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('booking_id')->nullable()->constrained()->onDelete('set null');
        $table->string('order_group', 100)->nullable();
        $table->decimal('amount', 10, 2);
        $table->enum('method', ['cash', 'card', 'online'])->default('online');
        $table->enum('status', ['pending', 'paid', 'failed'])->default('pending');
        $table->timestamp('paid_at')->nullable();
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('payments');
}
};
