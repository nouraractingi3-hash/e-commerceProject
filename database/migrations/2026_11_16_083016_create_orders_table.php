<?php

use App\Enum\StatusOrderEnum;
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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('address_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('coupon_id')->nullable()->constrained()->nullOnDelete();
            $table->string('coupon_code')->nullable();                // نسخة من الكود وقت الطلب
            $table->decimal('subtotal', 10, 2);                       // المجموع قبل الخصم
            $table->decimal('discount_amount', 10, 2)->default(0);    // قيمة الخصم الفعلية
            $table->decimal('total', 10, 2);                          // المجموع بعد الخصم
            $table->enum('status', [StatusOrderEnum::PENDING->value, StatusOrderEnum::PROCESSING->value, StatusOrderEnum::SHIPPED->value, StatusOrderEnum::DELIVERED->value, StatusOrderEnum::CANCELLED->value])->default(StatusOrderEnum::PENDING->value);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
