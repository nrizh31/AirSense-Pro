<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sensor_data', function (Blueprint $table) {
            $table->id();
            $table->float('aqi')->nullable(); // Air Quality Index
            $table->float('temperature')->nullable(); // Suhu (°C)
            $table->float('humidity')->nullable(); // Kelembaban (%)
            $table->boolean('motion_detected')->default(false); // PIR sensor
            $table->string('air_status')->nullable(); // Good/Moderate/Poor/Hazardous
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('sensor_data');
    }
};