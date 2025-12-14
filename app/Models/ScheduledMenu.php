<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduledMenu extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * CASTING PENTING!
     * Ini memaksa kolom 'tanggal_sajian' dibaca sebagai Object Carbon (Date),
     * bukan sekadar teks string.
     * Efeknya: Kita bisa pakai format(), isToday(), addDays() di controller/view.
     */
    protected $casts = [
        'tanggal_sajian' => 'date',
    ];

    /**
     * Relasi: Jadwal ini milik Menu siapa?
     * Kita butuh ini untuk mengambil nama & gambar makanan.
     */
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}