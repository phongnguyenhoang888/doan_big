<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Notifications\Notifiable;

class product extends Model
{
    //

    use  Notifiable;
    use Notifiable;
    protected $table = 'product';
    public $timestamp = true;

    protected $fillable = [
        'id','ten_san_pham', 'price', 'avatar', 'mo_ta',
    ];

}
