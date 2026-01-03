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
    Schema::create('customers', function (Blueprint $table) {
    $table->id();
    $table->string('brand_name');
    $table->string('brand_logo')->nullable();
    $table->string('company_name');
    $table->string('tax_number')->unique();
    $table->string('contact_name');
    $table->string('contact_phone');
    $table->text('company_address');
    $table->string('building');
    $table->string('floor');
    $table->date('start_date');
    $table->date('end_date')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
