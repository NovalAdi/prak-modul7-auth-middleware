<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Buyer extends Authenticatable
{
    protected $table = 'buyers';
    protected $fillable = [
        'name',
        'email',
        'password',
    ];
}
