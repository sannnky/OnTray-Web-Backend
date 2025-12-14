<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ScheduledMenu;
use App\Models\Subscription;
use Carbon\Carbon;

class ApiController extends Controller
{
    public function getWeeklyMenus()
    {
        // Ambil range tanggal minggu ini (Senin - Minggu)
        $start = Carbon::now()->startOfWeek();
        $end = Carbon::now()->endOfWeek();

        // Ambil jadwal menu yang tanggalnya ada di range tersebut
        $schedules = ScheduledMenu::with('menu')
                        ->whereBetween('tanggal_sajian', [$start, $end])
                        ->orderBy('tanggal_sajian')
                        ->get();

        // Format data untuk Flutter
        $data = $schedules->map(function($item) {
            return [
                'id' => $item->id,
                'tanggal' => $item->tanggal_sajian->format('Y-m-d'),
                'jenis_waktu' => $item->jenis_waktu,
                'nama_makanan' => $item->menu->nama_makanan,
                'gambar' => $item->menu->gambar,
                'deskripsi' => $item->menu->deskripsi,
            ];
        });

        return response()->json(['data' => $data]);
    }

    public function subscribe(Request $request)
    {
        Subscription::create([
            'user_nama' => $request->nama,
            'alamat_pengiriman' => $request->alamat,
            'paket_tipe' => $request->paket,
            'waktu_makan' => $request->waktu,
            'total_harga' => $request->harga,
        ]);
        return response()->json(['status' => 'success']);
    }

    public function getStatus(Request $request)
    {
        $data = Subscription::where('user_nama', $request->nama)->latest()->first();
        return response()->json(['data' => $data]);
    }
}