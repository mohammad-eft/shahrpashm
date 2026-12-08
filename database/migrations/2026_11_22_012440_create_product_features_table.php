
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_features', function (Blueprint $table) {
            $table->id();

            $table->integer('product_id');

            $table->integer('attribute_id');

            // ویژگی زیرمجموعه کدام مقدار است؟
            // برای ویژگی اصلی مقدار null خواهد بود.
            $table->integer('parent_value_id')->nullable();

            // نام و نوع ویژگی در زمان ثبت محصول
            $table->string('name')->nullable();
            $table->string('type')->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

          
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_features');
    }
};
