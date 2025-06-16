<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('product', function (Blueprint $table) {
            $table->string('ten_san_pham', 500)->change();
            $table->string('mo_ta', 500)->change();
        });
    }
    
    public function down()
    {
        Schema::table('product', function (Blueprint $table) {
            $table->string('ten_san_pham', 255)->change(); // Đặt lại độ dài ban đầu
            $table->string('mo_ta', 255)->change(); // Đặt lại độ dài ban đầu
        });
    }
    
};
