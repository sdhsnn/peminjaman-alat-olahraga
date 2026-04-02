<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Alat | SportRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); }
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
                <a href="/admin/peminjaman" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-orange-500 shadow-lg shadow-orange-900/20 text-white transition-all">
                    <i class="fas fa-calendar-plus w-5"></i> Sewa Alat
                </a>
                <a href="/admin/pengembalian" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 text-emerald-100/70 hover:text-white transition-all">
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
        
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            
            <div class="xl:col-span-1">
                <div class="sticky top-0">
                    <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-2">Sewa Alat</h1>
                    <p class="text-gray-500 mb-8">Input data peminjaman baru di sini.</p>

                    <div class="bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm">
                        <form action="#" class="space-y-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Pilih Member</label>
                                <div class="relative">
                                    <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-emerald-500"></i>
                                    <select class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-emerald-500/20 outline-none appearance-none font-semibold text-sm">
                                        <option>Cari Nama Atlet...</option>
                                        <option>Rian Hidayat</option>
                                        <option>Siti Aminah</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Alat Olahraga</label>
                                <div class="relative">
                                    <i class="fas fa-volleyball-ball absolute left-4 top-1/2 -translate-y-1/2 text-emerald-500"></i>
                                    <select class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-emerald-500/20 outline-none appearance-none font-semibold text-sm">
                                        <option>Pilih Alat...</option>
                                        <option>Bola Basket Spalding (Stok: 8)</option>
                                        <option>Raket Yonex Astrox (Stok: 5)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Jumlah</label>
                                    <input type="number" value="1" class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-emerald-500/20 outline-none font-semibold text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Durasi (Hari)</label>
                                    <input type="number" placeholder="1" class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-emerald-500/20 outline-none font-semibold text-sm">
                                </div>
                            </div>

                            <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-4 rounded-2xl shadow-lg shadow-orange-200 transition-all active:scale-95 flex items-center justify-center gap-2 mt-4">
                                <i class="fas fa-check-circle"></i> PROSES PINJAM
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="xl:col-span-2">
                <div class="flex items-center justify-between mb-6 mt-2">
                    <h2 class="text-xl font-bold text-gray-900">Peminjaman Berlangsung</h2>
                    <span class="bg-emerald-100 text-emerald-700 px-4 py-1 rounded-full text-xs font-bold uppercase tracking-tighter">5 Alat Sedang Disewa</span>
                </div>

                <div class="space-y-4">
                    <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-md transition-all flex items-center gap-6 group">
                        <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                            <i class="fas fa-table-tennis fa-2x"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-start mb-1">
                                <h3 class="font-extrabold text-gray-900">Yonex Astrox 88D Pro</h3>
                                <span class="text-[10px] font-black text-orange-500 bg-orange-50 px-2 py-1 rounded-md">DEADLINE: BESOK</span>
                            </div>
                            <div class="flex items-center gap-4 text-sm">
                                <p class="text-gray-500 font-medium"><i class="fas fa-user-circle mr-1 text-emerald-500"></i> Rian Hidayat</p>
                                <p class="text-gray-400">|</p>
                                <p class="text-gray-500 font-medium"><i class="fas fa-clock mr-1 text-emerald-500"></i> 2 Hari Lagi</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <button class="bg-gray-900 text-white text-xs font-bold px-5 py-2.5 rounded-xl hover:bg-emerald-600 transition-all">
                                KEMBALIKAN
                            </button>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-md transition-all flex items-center gap-6 group">
                        <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 group-hover:bg-blue-500 group-hover:text-white transition-colors">
                            <i class="fas fa-basketball-ball fa-2x"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-start mb-1">
                                <h3 class="font-extrabold text-gray-900">Spalding TF-1000 (3 Unit)</h3>
                                <span class="text-[10px] font-black text-gray-400 bg-gray-100 px-2 py-1 rounded-md">MULAI: HARI INI</span>
                            </div>
                            <div class="flex items-center gap-4 text-sm">
                                <p class="text-gray-500 font-medium"><i class="fas fa-user-circle mr-1 text-emerald-500"></i> Siti Aminah</p>
                                <p class="text-gray-400">|</p>
                                <p class="text-gray-500 font-medium"><i class="fas fa-clock mr-1 text-emerald-500"></i> 7 Hari Sewa</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <button class="bg-gray-900 text-white text-xs font-bold px-5 py-2.5 rounded-xl hover:bg-emerald-600 transition-all">
                                KEMBALIKAN
                            </button>
                        </div>
                    </div>

                </div>

                <div class="mt-8 p-10 border-2 border-dashed border-gray-200 rounded-[2.5rem] flex flex-col items-center justify-center text-gray-400">
                    <i class="fas fa-history fa-3x mb-4 opacity-20"></i>
                    <p class="font-bold text-sm uppercase tracking-widest">Riwayat Lengkap</p>
                    <button class="mt-4 text-emerald-600 font-bold text-sm hover:underline">Lihat Semua Laporan →</button>
                </div>
            </div>
        </div>

    </main>

</div>

</body>
</html>