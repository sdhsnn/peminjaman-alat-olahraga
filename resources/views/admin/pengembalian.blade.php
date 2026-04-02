<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian Alat | SportRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

<div class="flex h-screen overflow-hidden">

    <aside class="w-72 bg-[#062c21] text-white flex flex-col shadow-2xl">
        <div class="p-8 flex items-center gap-3">
            <div class="bg-emerald-500 p-2 rounded-xl rotate-3">
                <i class="fas fa-running text-white text-xl"></i>
            </div>
            <span class="text-xl font-extrabold tracking-tight italic">SPORT<span class="text-emerald-400">RENT</span></span>
        </div>

        <nav class="flex-1 px-6 space-y-2">
            <p class="text-[10px] font-bold text-emerald-500/50 uppercase tracking-[0.2em] mb-4">Main Menu</p>
            <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 text-emerald-100/70 hover:text-white transition-all">
                <i class="fas fa-chart-pie w-5"></i> Dashboard
            </a>
            <a href="/admin/users" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 text-emerald-100/70 hover:text-white transition-all">
                <i class="fas fa-user-friends w-5"></i> Member Atlet
            </a>
            <a href="/admin/alat" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 text-emerald-100/70 hover:text-white transition-all">
                <i class="fas fa-volleyball-ball w-5"></i> Katalog Alat
            </a>
            
            <div class="pt-6">
                <p class="text-[10px] font-bold text-emerald-500/50 uppercase tracking-[0.2em] mb-4">Transaksi</p>
                <a href="/admin/peminjaman" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 text-emerald-100/70 hover:text-white transition-all">
                    <i class="fas fa-calendar-plus w-5"></i> Sewa Alat
                </a>
                <a href="/admin/pengembalian" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-600 shadow-lg shadow-emerald-900/20 text-white transition-all">
                    <i class="fas fa-file-import w-5"></i> Pengembalian
                </a>
            </div>
        </nav>

        <div class="p-6 border-t border-emerald-900/50">
            <form method="POST" action="/logout">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <button class="flex items-center justify-center gap-2 w-full bg-orange-500 hover:bg-orange-600 text-white px-4 py-3 rounded-xl transition-all font-bold text-sm shadow-lg shadow-orange-900/20">
                    <i class="fas fa-power-off"></i> LOGOUT
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-10">
        
        <div class="flex justify-between items-end mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Proses Pengembalian</h1>
                <p class="text-gray-500">Selesaikan transaksi peminjaman dan cek kondisi alat.</p>
            </div>
            <div class="text-right">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1 text-emerald-600">Selesai Hari Ini</p>
                <p class="text-2xl font-black text-gray-900">24 Alat</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1">
                <div class="bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm border-t-4 border-t-emerald-500">
                    <h2 class="text-lg font-bold mb-6 flex items-center gap-2">
                        <i class="fas fa-qrcode text-emerald-500"></i> Scan / Input ID Pinjam
                    </h2>
                    <form action="#" class="space-y-6">
                        <div class="relative">
                            <input type="text" placeholder="Masukkan Kode Peminjaman..." class="w-full px-5 py-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 outline-none font-bold text-sm transition-all">
                            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-emerald-500">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>

                        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100 space-y-3">
                            <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest">Detail Terdeteksi</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center text-emerald-600 shadow-sm">
                                    <i class="fas fa-table-tennis"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Yonex Astrox 88D Pro</p>
                                    <p class="text-[10px] text-gray-500 italic">Peminjam: Rian Hidayat</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Kondisi Saat Kembali</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" name="condition" class="hidden peer" checked>
                                    <div class="text-center p-3 rounded-xl border border-gray-200 bg-white text-gray-500 font-bold text-xs peer-checked:bg-emerald-500 peer-checked:text-white peer-checked:border-emerald-500 transition-all">
                                        <i class="fas fa-check-circle mb-1 block text-sm"></i> BAIK
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="condition" class="hidden peer">
                                    <div class="text-center p-3 rounded-xl border border-gray-200 bg-white text-gray-500 font-bold text-xs peer-checked:bg-rose-500 peer-checked:text-white peer-checked:border-rose-500 transition-all">
                                        <i class="fas fa-exclamation-triangle mb-1 block text-sm"></i> RUSAK
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Catatan Tambahan</label>
                            <textarea rows="3" placeholder="Misal: Senar kendor, bola kurang angin..." class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 outline-none text-sm"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-[#062c21] hover:bg-emerald-800 text-white font-bold py-4 rounded-2xl shadow-xl transition-all active:scale-95 flex items-center justify-center gap-2 uppercase tracking-widest text-xs">
                            <i class="fas fa-save"></i> Simpan Pengembalian
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm overflow-hidden relative">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-xl font-bold text-gray-900">Riwayat Pengembalian Terbaru</h2>
                        <button class="text-emerald-600 font-bold text-sm hover:underline">Ekspor Laporan (Excel)</button>
                    </div>

                    <div class="space-y-0">
                        <div class="grid grid-cols-5 px-4 py-3 bg-gray-50 rounded-xl mb-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                            <div class="col-span-2">Alat & Atlet</div>
                            <div>Tgl Kembali</div>
                            <div>Kondisi</div>
                            <div class="text-right">Denda</div>
                        </div>

                        <div class="grid grid-cols-5 px-4 py-5 items-center hover:bg-gray-50/80 rounded-2xl transition-all border-b border-gray-50">
                            <div class="col-span-2 flex items-center gap-4">
                                <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-basketball-ball"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Bola Spalding</p>
                                    <p class="text-[10px] text-gray-400">Andi Pratama</p>
                                </div>
                            </div>
                            <div class="text-xs font-semibold text-gray-600">02 Apr, 10:45</div>
                            <div>
                                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold">NORMAL</span>
                            </div>
                            <div class="text-right text-sm font-black text-gray-300">-</div>
                        </div>

                        <div class="grid grid-cols-5 px-4 py-5 items-center hover:bg-gray-50/80 rounded-2xl transition-all border-b border-gray-50">
                            <div class="col-span-2 flex items-center gap-4">
                                <div class="w-10 h-10 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-volleyball-ball"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Bola Voli Mikasa</p>
                                    <p class="text-[10px] text-gray-400">Siti Aminah</p>
                                </div>
                            </div>
                            <div class="text-xs font-semibold text-gray-600">02 Apr, 09:20</div>
                            <div>
                                <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-[10px] font-bold">RUSAK RINGAN</span>
                            </div>
                            <div class="text-right text-sm font-black text-rose-600">Rp 25.000</div>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
                        <p>Menampilkan 10 data terakhir</p>
                        <div class="flex gap-4">
                            <button class="hover:text-emerald-500 transition-colors"><i class="fas fa-chevron-left"></i></button>
                            <button class="hover:text-emerald-500 transition-colors"><i class="fas fa-chevron-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>

</div>

</body>
</html>