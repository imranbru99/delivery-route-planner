<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0128_record', function (Blueprint $table) {
            $table->id();
            $table->string('stop_name');
            $table->string('route_code');
            $table->dateTime('window_start')->nullable();
            $table->string('ticket_no');
            $table->boolean('allergy_flag')->default(false);
            $table->decimal('money_amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0128_record');
    }
};
