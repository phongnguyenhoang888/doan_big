<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
class Blog extends Model
{
    //
    use  Notifiable;
    use Notifiable;
    protected $table = 'blogs';
    public $timestamp = true;

    protected $fillable = [
        'id','rate', 'id_blog', 'id_user',
    ];
}
