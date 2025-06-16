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
        Schema::table('my_product', function (Blueprint $table) {
            //
            $table->text('description')->nullable()->after('hinhanh'); // Thêm cột mô tả sau cột "name"
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('my_product', function (Blueprint $table) {
            //
            $table->dropColumn('description');
        });
    }
};
