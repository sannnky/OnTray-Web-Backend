<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Jika nanti kamu butuh manipulasi status pengiriman secara spesifik
    // (misal warna badge otomatis berdasarkan status), bisa tambah accessor di sini.
    // Tapi untuk sekarang, standard saja sudah cukup.
}