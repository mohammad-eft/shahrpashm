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
        Schema::create('discunt_codes', function (Blueprint $table) {
            $table->id();
            $table->string("title")->nullable();
            $table->string("code")->unique();
            $table->string("percent")->nullable();
            $table->string("number")->nullable();
            $table->string("is_active");
            $table->string('usage_limit')->nullable();
            $table->string('discunt_type');
            $table->string('discunt_value');
            $table->string('free_shipping')->nullable();
            $table->string('start_date')->nullable();
            $table->string('end_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discunt_codes');
    }
};
