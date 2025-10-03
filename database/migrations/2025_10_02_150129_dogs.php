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
        Schema::create('dogs', function (Blueprint $table) {
            $table->id();
            $table->string('serial_no')->unique();
            $table->string('name');
            $table->string('color');
            $table->string('class');
            $table->string('gender');
            $table->enum('status', [0, 1]);
            $table->integer('age');
            $table->string('head_size');
            $table->string('height');
            $table->json('images')->nullable();
            $table->json('registries');
            $table->string('description')->nullable();
            $table->string('pedigree')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
