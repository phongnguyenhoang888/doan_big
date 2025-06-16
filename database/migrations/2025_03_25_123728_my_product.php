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
        Schema::create('my_product', function (Blueprint $table) {
            $table->id(); // Tự động tăng, khóa chính
            $table->integer('id_user'); // ID người dùng
            $table->string('name'); // Tên sản phẩm
            $table->decimal('price', 10, 2); // Giá sản phẩm
            $table->integer('id_category'); // ID danh mục
            $table->integer('id_brand'); // ID thương hiệu
            $table->tinyInteger('status')->default(0); // Trạng thái: 0 hoặc 1
            $table->integer('sale')->default(0); // Giảm giá, mặc định 0
            $table->string('company')->nullable(); // Công ty (có thể null)
            $table->string('hinhanh')->nullable(); // Hình ảnh (có thể null)
            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('my_product');
    }
};
