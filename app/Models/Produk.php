<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Kategori;

class Produk extends Model
{
    use HasFactory;

   protected $fillable = ['nama', 'slug', 'kategori_id', 'harga', 'stok', 'deskripsi', 'foto'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
    
}
