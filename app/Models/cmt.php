<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class cmt extends Model
{
    //
    use HasFactory, Notifiable; // Chỉ dùng một lần

    protected $table = 'cmt'; // Tên bảng trong database

    public $timestamps = true; // Cần viết đúng `timestamps`, không phải `timestamp`

    protected $fillable = [
        'id', 'cmt', 'id_blog', 'id_user', 'avatar_user', 'name_user', 'level'
    ];
   
}
