<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\ScheduledMenu;
use App\Models\Subscription;
use Carbon\Carbon;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::all(); // List semua makanan mentah
        $subs = Subscription::latest()->get();
        
        // Data Jadwal Minggu Ini (Untuk Tabel Dashboard)
        $jadwal = ScheduledMenu::with('menu')
                    ->whereBetween('tanggal_sajian', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                    ->get();

        // Hitung Porsi Hari Ini (Untuk Kartu Statistik)
        $today = Carbon::today();
        $todaysMenuLunch = ScheduledMenu::where('tanggal_sajian', $today)->where('jenis_waktu', 'lunch')->exists();
        $todaysMenuDinner = ScheduledMenu::where('tanggal_sajian', $today)->where('jenis_waktu', 'dinner')->exists();

        // Hitung orderan aktif yg belum selesai
        $lunchCount = Subscription::whereIn('waktu_makan', ['lunch', 'both'])->where('status_pengiriman', '!=', 'selesai')->count();
        $dinnerCount = Subscription::whereIn('waktu_makan', ['dinner', 'both'])->where('status_pengiriman', '!=', 'selesai')->count();
        
        // Jika hari ini tidak ada menu jadwal, porsi masak 0
        if(!$todaysMenuLunch) $lunchCount = 0;
        if(!$todaysMenuDinner) $dinnerCount = 0;

        return view('dashboard', compact('menus', 'subs', 'jadwal', 'lunchCount', 'dinnerCount'));
    }

    // Tambah Makanan Dasar
    public function storeMenu(Request $request) {
        Menu::create($request->all());
        return back();
    }
    
    // Hapus Makanan Dasar
    public function deleteMenu($id) {
        Menu::destroy($id);
        return back();
    }

    // Set Jadwal (Tanggal X makan apa)
    public function storeSchedule(Request $request) {
        ScheduledMenu::updateOrCreate(
            ['tanggal_sajian' => $request->tanggal, 'jenis_waktu' => $request->jenis_waktu],
            ['menu_id' => $request->menu_id]
        );
        return back();
    }

    // Hapus Jadwal
    public function deleteSchedule($id) {
        ScheduledMenu::destroy($id);
        return back();
    }

    // Update Status Order
    public function updateStatus($id, $status) {
        Subscription::where('id', $id)->update(['status_pengiriman' => $status]);
        return back();
    }
}