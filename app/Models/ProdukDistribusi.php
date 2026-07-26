<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukDistribusi extends Model
{
    protected $table = 'produk_distribusis';

    protected $fillable = [
        'produk_id',
        'tujuan_distribusi',
        'jumlah',
        'tanggal_kirim',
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
