<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    // $guarded = [] artinya semua kolom boleh diisi (mass assignment)
    protected $guarded = [];

    /**
     * Relasi: Satu Menu bisa dijadwalkan berkali-kali.
     * (Opsional, berguna jika nanti mau cek history kapan menu ini disajikan)
     */
    public function scheduledMenus()
    {
        return $this->hasMany(ScheduledMenu::class);
    }
}