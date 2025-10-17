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
        Schema::create('dog_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dog_id');
            $table->string('invoice_number');
            $table->string('client_name');
            $table->string('client_address');
            $table->string('client_phone');
            $table->string('client_email');
            $table->string('price');
            $table->string('deposit');
            $table->string('payment_type');
            $table->string('payment_method');
            $table->string('amount_in_words');
            $table->string('currency');
            $table->string('note');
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
