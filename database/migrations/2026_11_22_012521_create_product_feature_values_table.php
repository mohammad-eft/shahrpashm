
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_feature_values', function (Blueprint $table) {
            $table->id();

            $table->integer('product_feature_id');

            $table->string('name');

            // قیمت اصلی این مقدار یا ترکیب
            $table->bigInteger('original_price')->nullable();

            // قیمت ویژه این مقدار یا ترکیب
            $table->bigInteger('special_price')->nullable();

            $table->unsignedInteger('sort_order')->default(0);
            $table->string('weight')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_feature_values');
    }
};
