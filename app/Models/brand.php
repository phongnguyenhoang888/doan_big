<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class brand extends Model
{
    //
    use  Notifiable;
    use Notifiable;
    protected $table = 'brand';
    public $timestamp = true;

    protected $fillable = [
        'id','brand',
    ];
    //
}
