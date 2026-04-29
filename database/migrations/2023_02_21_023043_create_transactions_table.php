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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->string('type');
            $table->decimal('amount', $precision = 8, $scale = 2);
            $table->decimal('balance', $precision = 8, $scale = 2)->nullable();
            $table->integer('status');
            $table->string('source_wallet')->nullable();
            $table->string('source_address')->nullable();
            $table->string('destination_wallet')->nullable();
            $table->string('destination_address')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
