<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = [
        'user_id', 'paket', 'jumlah_sepatu', 'layanan_tambahan', 'total_biaya', 'status'
    ];

    // Karena layanan_tambahan disave sebagai JSON, kita beritahu laravel
    // agar otomatis mengubahnya menjadi Array saat ditarik dari databse.
    protected $casts = [
        'layanan_tambahan' => 'array'
    ];

    // Relasi: Sebuah pesanan dimiliki oleh satu User 
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
