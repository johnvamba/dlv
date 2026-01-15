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
            $table->float('ask');
            $table->float('bid');
            $table->float('volume');
            $table->float('price');
            $table->float('size');
            $table->float('rfq_volume');
            $table->timestamp('time');
            $table->float('diff_ask_bid')->default(0);
            $table->float('diff_ask_price')->default(0);
            $table->float('diff_bid_price')->default(0);
            $table->timestamps();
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
