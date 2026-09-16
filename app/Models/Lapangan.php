<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lapangan extends Model
{
    protected $fillable = [
        'nama_lapangan',
        'tipe',
        'harga_per_jam',
        'kapasitas',
        'fasilitas',
        'status',
        'gambar',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}