<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class category extends Model
{
    use  Notifiable;
    use Notifiable;
    protected $table = 'category';
    public $timestamp = true;

    protected $fillable = [
        'id','category',
    ];
    //
}
