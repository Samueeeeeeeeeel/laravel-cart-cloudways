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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique()->nulable(false);
            $table->string('details')->nulable(false);
            $table->text('descriptions')->nulable(false);
            $table->text('brand')->nulable(false);
            $table->double('price')->nulable(false);
            $table->double('shiping_cost');
            $table->string('image')->nulable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
