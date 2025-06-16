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
        Schema::create('blogs', function (Blueprint $table) {


            $table->id(); // Tạo khóa chính tự động tăng
            $table->unsignedTinyInteger('rate'); // Giá trị đánh giá (1-5)
            $table->unsignedBigInteger('id_blog'); // Liên kết bài viết
            $table->unsignedBigInteger('id_user'); // Liên kết người dùng
            $table->timestamp('created_at')->useCurrent(); // Thời gian đánh giá
            $table->timestamp('updated_at')->nullable();


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
