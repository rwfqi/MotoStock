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
        Schema::table('stock_adjustments', function (Blueprint $table) {

            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->integer('old_stock');

            $table->integer('new_stock');

            $table->integer('difference');

            $table->text('reason');

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->date('adjustment_date');

        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_adjustments', function (Blueprint $table) {
            //
        });
    }
};
