<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    // Ini penting untuk mengizinkan 'nama' disimpan lewat create()
    protected $fillable = ['nama',];
}
