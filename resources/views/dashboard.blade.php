<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>OnTray Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body{font-family:'Poppins',sans-serif} ::-webkit-scrollbar{width:8px} ::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:4px}</style>
    <script>tailwind.config={theme:{extend:{colors:{primary:'#3B82F6',secondary:'#FF6B6B'}}}}</script>
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden text-gray-800">

    <aside class="w-64 bg-white shadow-xl flex flex-col z-20">
        <div class="h-16 flex items-center px-6 border-b">
            <h1 class="text-2xl font-bold text-primary"><i class="fas fa-utensils mr-2"></i> OnTray</h1>
        </div>
        <nav class="flex-1 p-4 space-y-2">
            <a href="#" class="flex items-center px-4 py-3 bg-blue-50 text-primary rounded-xl font-bold"><i class="fas fa-home w-8"></i> Dashboard</a>
            <div class="px-4 pt-4 text-xs font-bold text-gray-400 uppercase">Manajemen</div>
            <a href="#orders" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-xl"><i class="fas fa-box w-8"></i> Pesanan</a>
            <a href="#menus" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-xl"><i class="fas fa-book-open w-8"></i> Master Menu</a>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-y-auto">
        <div class="p-8">
            <h2 class="text-3xl font-bold mb-2">Selamat Datang, Admin!</h2>
            <p class="text-gray-500 mb-8">Kelola katering harian dan pantau pengiriman.</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl p-6 text-white shadow-lg shadow-blue-200">
                    <p class="text-blue-100 text-sm font-medium">Porsi Masak (Lunch)</p>
                    <h3 class="text-4xl font-bold mt-1">{{ $lunchCount }} <span class="text-lg opacity-80">Box</span></h3>
                </div>
                <div class="bg-gradient-to-r from-slate-700 to-slate-800 rounded-2xl p-6 text-white shadow-lg shadow-slate-300">
                    <p class="text-slate-300 text-sm font-medium">Porsi Masak (Dinner)</p>
                    <h3 class="text-4xl font-bold mt-1">{{ $dinnerCount }} <span class="text-lg opacity-80">Box</span></h3>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <p class="text-gray-400 text-sm font-medium">Total Langganan</p>
                    <h3 class="text-4xl font-bold text-gray-800 mt-1">{{ count($subs) }}</h3>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-lg">Jadwal Minggu Ini</h3>
                        <span class="text-xs bg-blue-100 text-blue-600 px-3 py-1 rounded-full font-bold">{{ \Carbon\Carbon::now()->startOfWeek()->format('d M') }} - {{ \Carbon\Carbon::now()->endOfWeek()->format('d M') }}</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                                <tr><th class="p-3 rounded-l-lg">Hari/Tanggal</th><th class="p-3">Lunch Menu</th><th class="p-3 rounded-r-lg">Dinner Menu</th></tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @for($i=0; $i<7; $i++)
                                @php 
                                    $d = \Carbon\Carbon::now()->startOfWeek()->addDays($i);
                                    $l = $jadwal->where('tanggal_sajian', $d)->firstWhere('jenis_waktu', 'lunch');
                                    $dn = $jadwal->where('tanggal_sajian', $d)->firstWhere('jenis_waktu', 'dinner');
                                @endphp
                                <tr class="hover:bg-gray-50 {{ $d->isToday() ? 'bg-yellow-50' : '' }}">
                                    <td class="p-3 font-bold">
                                        {{ $d->locale('id')->isoFormat('dddd') }} 
                                        <div class="text-xs font-normal text-gray-400">{{ $d->format('d M Y') }}</div>
                                    </td>
                                    <td class="p-3">
                                        @if($l) <div class="flex items-center justify-between"><span class="text-blue-600 font-semibold">{{ $l->menu->nama_makanan }}</span><a href="/schedule/delete/{{$l->id}}" class="text-gray-300 hover:text-red-500 ml-2"><i class="fas fa-times"></i></a></div> @else <span class="text-gray-300">-</span> @endif
                                    </td>
                                    <td class="p-3">
                                        @if($dn) <div class="flex items-center justify-between"><span class="text-slate-600 font-semibold">{{ $dn->menu->nama_makanan }}</span><a href="/schedule/delete/{{$dn->id}}" class="text-gray-300 hover:text-red-500 ml-2"><i class="fas fa-times"></i></a></div> @else <span class="text-gray-300">-</span> @endif
                                    </td>
                                </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="font-bold text-lg mb-4 text-primary">Atur Jadwal Menu</h3>
                        <form action="{{ route('schedule.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="text-xs font-bold text-gray-500 uppercase">Pilih Tanggal</label>
                                <input type="date" name="tanggal" class="w-full border rounded-lg p-2 text-sm bg-gray-50" required>
                            </div>
                            <div class="mb-3">
                                <label class="text-xs font-bold text-gray-500 uppercase">Waktu</label>
                                <select name="jenis_waktu" class="w-full border rounded-lg p-2 text-sm bg-gray-50">
                                    <option value="lunch">Lunch (Siang)</option>
                                    <option value="dinner">Dinner (Malam)</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="text-xs font-bold text-gray-500 uppercase">Pilih Makanannya</label>
                                <select name="menu_id" class="w-full border rounded-lg p-2 text-sm bg-gray-50">
                                    @foreach($menus as $menu) <option value="{{$menu->id}}">{{$menu->nama_makanan}}</option> @endforeach
                                </select>
                            </div>
                            <button class="w-full bg-primary text-white font-bold py-2 rounded-lg hover:bg-blue-600">Simpan Jadwal</button>
                        </form>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100" id="menus">
                        <h3 class="font-bold text-lg mb-4 text-gray-700">Input Data Makanan Baru</h3>
                        <form action="{{ route('menu.store') }}" method="POST">
                            @csrf
                            <input type="text" name="nama_makanan" placeholder="Nama Makanan" class="w-full border rounded-lg p-2 mb-2 text-sm" required>
                            <input type="text" name="gambar" placeholder="URL Gambar" class="w-full border rounded-lg p-2 mb-2 text-sm" required>
                            <textarea name="deskripsi" placeholder="Deskripsi Singkat" class="w-full border rounded-lg p-2 mb-2 text-sm"></textarea>
                            <button class="w-full bg-secondary text-white font-bold py-2 rounded-lg hover:opacity-90">Tambah Menu</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden" id="orders">
                <div class="p-6 border-b"><h3 class="font-bold text-lg">Daftar Langganan & Status Pengiriman</h3></div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                            <tr><th class="p-4">Customer</th><th class="p-4">Paket</th><th class="p-4">Status</th><th class="p-4 text-center">Aksi</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($subs as $sub)
                            <tr class="hover:bg-gray-50">
                                <td class="p-4 font-bold">{{ $sub->user_nama }}<div class="text-xs text-gray-400 font-normal">{{ $sub->alamat_pengiriman }}</div></td>
                                <td class="p-4"><span class="bg-blue-50 text-blue-600 px-2 py-1 rounded text-xs font-bold uppercase">{{ $sub->paket_tipe }}</span><div class="text-xs mt-1">{{ $sub->waktu_makan }}</div></td>
                                <td class="p-4"><span class="px-2 py-1 rounded text-xs font-bold uppercase bg-gray-100 text-gray-600">{{ $sub->status_pengiriman }}</span></td>
                                <td class="p-4 flex justify-center gap-2">
                                    <a href="/update-status/{{$sub->id}}/dimasak" class="bg-yellow-400 text-white p-2 rounded hover:bg-yellow-500"><i class="fas fa-fire"></i></a>
                                    <a href="/update-status/{{$sub->id}}/diantar" class="bg-blue-500 text-white p-2 rounded hover:bg-blue-600"><i class="fas fa-truck"></i></a>
                                    <a href="/update-status/{{$sub->id}}/selesai" class="bg-green-500 text-white p-2 rounded hover:bg-green-600"><i class="fas fa-check"></i></a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>