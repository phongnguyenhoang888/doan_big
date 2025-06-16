<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;


class country extends Model
{
    //
    use  Notifiable;
    use Notifiable;
    protected $table = 'country';
    public $timestamp = true;

    protected $fillable = [
        'id','quoc_gia',
    ];



}
