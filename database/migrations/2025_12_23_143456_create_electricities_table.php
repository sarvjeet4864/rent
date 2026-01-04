<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('electricity_bills', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('room_id'); // Foreign key
            $table->decimal('previous_reading', 8, 2);
            $table->decimal('unit_rate', 8, 2);
            $table->decimal('amount', 10, 2);
            $table->string('month');
            $table->boolean('paid')->default(false);
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('room_id')->references('id')->on('rooms')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('electricity_bills');
    }
};
