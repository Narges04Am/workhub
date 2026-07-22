<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('spaces', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->enum('type', ['desk', 'meeting_room', 'private_office']);
        $table->integer('capacity')->default(1);
        $table->decimal('price_per_hour', 10, 2)->nullable();
        $table->decimal('price_per_day', 10, 2)->nullable();
        $table->decimal('price_per_month', 10, 2)->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('spaces');
}
};
