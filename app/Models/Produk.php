<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = ['nama_produk', 'stok'];

    public function produksi()
    {
        return $this->hasMany(ProdukProduksi::class);
    }

    public function distribusi()
    {
        return $this->hasMany(ProdukDistribusi::class);
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}
