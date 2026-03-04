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
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->foreignId('purchase_detail_id')->constrained('purchase_details')->restrictOnDelete();
            $table->date('received_date')->useCurrent();
            $table->integer('quantity_received')->nullable()->default(0);
            $table->integer('quantity_remaining')->nullable()->default(0);
            $table->decimal('cost_per_pack', 10, 2);
            $table->date('exp_date')->nullable();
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
