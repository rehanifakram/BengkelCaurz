<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 30);
            $table->text('address')->nullable();
            $table->timestamps();
        });

        Schema::create('motorcycles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('plate_number', 20)->unique();
            $table->string('brand', 60);
            $table->string('model', 80);
            $table->unsignedSmallInteger('year')->nullable();
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('base_price');
            $table->timestamps();
        });

        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['rekanan', 'online'])->default('rekanan');
            $table->string('contact')->nullable();
            $table->timestamps();
        });

        Schema::create('spareparts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['oli', 'non-oli'])->default('non-oli');
            $table->integer('stock')->default(0);
            $table->unsignedBigInteger('sell_price');
            $table->timestamps();
        });

        Schema::create('sparepart_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sparepart_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('qty');
            $table->unsignedBigInteger('buy_price');
            $table->date('purchase_date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('motorcycle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('status', [
                'Booking',
                'Dibongkar',
                'Pengerjaan',
                'Selesai',
                'Test Ride',
                'Dibayar',
            ])->default('Booking');
            $table->unsignedBigInteger('machining_fee')->default(0);
            $table->unsignedBigInteger('total_amount')->default(0);
            $table->text('notes')->nullable();
            $table->date('booking_date');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('work_order_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('price');
            $table->timestamps();
        });

        Schema::create('work_order_spareparts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sparepart_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('qty');
            $table->unsignedBigInteger('price');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_order_spareparts');
        Schema::dropIfExists('work_order_services');
        Schema::dropIfExists('work_orders');
        Schema::dropIfExists('sparepart_purchases');
        Schema::dropIfExists('spareparts');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('services');
        Schema::dropIfExists('motorcycles');
        Schema::dropIfExists('customers');
    }
};
