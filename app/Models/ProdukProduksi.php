<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukProduksi extends Model
{
    protected $table = 'produk_produksis';

    protected $fillable = [
        'produk_id',
        'nama_batch',
        'jumlah',
        'tanggal_produksi',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}

