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
        // xoa cot trong sql
        Schema::table('cmt', function (Blueprint $table) {
            $table->dropColumn('cmt_con'); // Thay 'name_user' bằng cột bạn muốn xóa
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
