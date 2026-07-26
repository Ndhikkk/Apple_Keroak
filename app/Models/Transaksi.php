<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User; // pastikan namespace User benar, biasanya di App\Models\User

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'produk_id',
        'jumlah',
        'jenis_transaksi',
        'tanggal_transaksi',
        'user_id',
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}
