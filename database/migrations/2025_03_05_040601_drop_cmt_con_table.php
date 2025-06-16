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
        //
        Schema::dropIfExists('cmt_con'); // Xóa bảng cmt_con
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::create('cmt', function (Blueprint $table) {
            $table->id();
            $table->text('cmt'); // Nội dung comment
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_blog');
            $table->string('avatar_user')->nullable();
            $table->string('name_user');
            $table->tinyInteger('level')->default(0);
            $table->timestamp('time')->useCurrent();
            $table->timestamps();
        });
    }
};
