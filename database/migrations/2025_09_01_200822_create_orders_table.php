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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Jo‘natuvchi ma'lumotlari
            $table->string('senderPhone', 20);
            $table->unsignedBigInteger('postTypeId')->nullable(); // masalan: tezkor, oddiy, h.k.
            $table->unsignedBigInteger('senderRegionId')->nullable();
            $table->unsignedBigInteger('senderCityId')->nullable();
            $table->unsignedBigInteger('senderBranchId')->nullable();
            $table->string('senderAddress')->nullable();
            $table->decimal('weight', 8, 2)->nullable(); // kg
            $table->string('senderReal')->nullable(); // haqiqiy ism yoki kompaniya
            $table->json('senderData')->nullable(); // qo‘shimcha ma’lumotlar

            // Qabul qiluvchi ma'lumotlari
            $table->boolean('receiverDelivery')->default(false); // yetkazib berish xizmati bormi
            $table->string('receiverPhone', 20);
            $table->string('receiverPhone1', 20)->nullable();
            $table->string('receiver')->nullable(); // ism yoki kompaniya
            $table->unsignedBigInteger('receiverRegionId')->nullable();
            $table->unsignedBigInteger('receiverCityId')->nullable();
            $table->unsignedBigInteger('receiverBranchId')->nullable();
            $table->string('receiverAddress')->nullable();
            $table->string('receiverReal')->nullable();
            $table->decimal('price', 10, 2)->default(0); // summa
            $table->json('receiverData')->nullable();

            // Buyurtma statusi
            $table->enum('status', ['pending', 'shipped', 'delivered', 'cancelled'])->default('pending');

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
