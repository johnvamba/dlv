<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ticks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trade_id');
            $table->float('ask')->nullable();
            $table->float('bid')->nullable();
            $table->float('volume')->nullable();
            $table->float('price')->nullable();
            $table->float('size')->nullable();
            $table->float('rfq_volume')->nullable();
            $table->timestamp('time')->nullable();
            $table->float('diff_ask_bid')->default(0);
            $table->float('diff_ask_price')->default(0);
            $table->float('diff_bid_price')->default(0);
            $table->timestamps();

            $table->unique(['trade_id', 'time']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticks');
    }
};
