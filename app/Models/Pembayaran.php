<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'booking_id',
        'nama_pengirim',
        'metode_pembayaran',
        'jumlah_bayar',
        'bukti_pembayaran',
        'status',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}