<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
class my_product extends Model
{
    //
    use  Notifiable;
    use Notifiable;
    protected $table = 'my_product';
    public $timestamp = true;
    protected $fillable = [
        'id', 'id_user','name','price', 'id_category', 'id_brand', 'status', 'sale', 'company', 'hinhanh' , 'description',
    ];

}
