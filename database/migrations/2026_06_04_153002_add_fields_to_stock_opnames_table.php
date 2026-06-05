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
        Schema::table('stock_opnames', function (Blueprint $table) {

            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->integer('system_stock');

            $table->integer('physical_stock');

            $table->integer('difference');

            $table->enum('status', [
                'match',
                'mismatch'
            ]);

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->date('opname_date');

        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_opnames', function (Blueprint $table) {
            //
        });
    }
};
