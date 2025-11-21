<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Seller extends Authenticatable
{
    protected $table = 'sellers';
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    public function produks()
    {
        return $this->hasMany(Produk::class);
    }
}
