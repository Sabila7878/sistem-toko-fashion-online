<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Pesanan extends Model
{
    protected $fillable = [
        'user_id', 'nama', 'alamat', 'no_hp', 'produk', 'jumlah', 'total'
    ];
}
