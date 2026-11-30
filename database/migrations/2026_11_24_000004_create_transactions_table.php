<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();    // pembeli
            $table->foreignId('cashier_id')->nullable()->constrained('users')->nullOnDelete(); // kasir
            $table->string('channel')->default('kasir');            // kasir | online
            $table->string('customer_name')->nullable();
            $table->unsignedBigInteger('total')->default(0);
            $table->unsignedBigInteger('paid_amount')->default(0);
            $table->unsignedBigInteger('change_amount')->default(0);
            $table->string('payment_method')->default('cash');      // cash | midtrans
            $table->string('payment_detail')->nullable();           // detail transfer bank (dari gateway)
            $table->string('payment_status')->default('pending');   // pending | paid | failed | expired
            $table->string('order_status')->default('selesai');     // menunggu_pembayaran | diproses | siap_diambil | selesai | dibatalkan
            $table->string('pickup_method')->nullable();            // ambil_sendiri
            $table->text('note')->nullable();
            $table->string('snap_token')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('transaction_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->cascadeOnDelete();
            $table->foreignId('book_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');                 // snapshot judul
            $table->unsignedBigInteger('price');     // snapshot harga
            $table->unsignedInteger('qty');
            $table->unsignedBigInteger('subtotal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_items');
        Schema::dropIfExists('transactions');
    }
};
