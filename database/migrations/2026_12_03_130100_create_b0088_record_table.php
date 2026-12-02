<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0088_record', function (Blueprint $table) {
            $table->id();
            $table->string('stop_name');
            $table->string('route_code');
            $table->dateTime('window_start')->nullable();
            $table->boolean('pod_captured')->default(false);
            $table->boolean('allergy_flag')->default(false);
            $table->string('priority_band');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0088_record');
    }
};
