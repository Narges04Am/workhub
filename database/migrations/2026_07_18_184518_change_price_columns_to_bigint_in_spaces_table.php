<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {  
        Schema::table('spaces', function (Blueprint $table)
        {
            $table->bigInteger('price_per_hour')->nullable()->change();
            $table->bigInteger('price_per_day')->nullable()->change();
            $table->bigInteger('price_per_month')->nullable()->change();
        }); 
    }
    

    public function down(): void
    {
        Schema::table('spaces', function (Blueprint $table) {
             $table->integer('price_per_hour')->change();
             $table->integer('price_per_day')->change();
             $table->integer('price_per_month')->change();
        });
    }
};