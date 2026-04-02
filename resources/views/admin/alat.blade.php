<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Alat | SportRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .card-shadow { box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

<div class="flex h-screen overflow-hidden">

    <aside class="w-72 bg-[#062c21] text-white flex flex-col shadow-2xl">
        <div class="p-8 flex items-center gap-3">
            <div class="bg-emerald-500 p-2 rounded-xl rotate-3 shadow-lg shadow-emerald-500/20">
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
            <a href="/admin/alat" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-600 shadow-lg shadow-emerald-900/20 text-white transition-all">
                <i class="fas fa-volleyball-ball w-5"></i> Katalog Alat
            </a>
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
        
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Katalog Peralatan</h1>
                <p class="text-gray-500">Kelola stok, kondisi, dan kategori alat olahraga.</p>
            </div>
            <button class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-2xl font-bold flex items-center justify-center gap-2 shadow-lg shadow-emerald-200 transition-all active:scale-95">
                <i class="fas fa-plus-circle"></i> Tambah Alat Baru
            </button>
        </div>

        <div class="flex flex-wrap gap-3 mb-8">
            <button class="px-5 py-2 rounded-full bg-emerald-600 text-white font-bold text-sm">Semua Alat</button>
            <button class="px-5 py-2 rounded-full bg-white border border-gray-200 text-gray-600 font-bold text-sm hover:bg-emerald-50 transition-all">Bola</button>
            <button class="px-5 py-2 rounded-full bg-white border border-gray-200 text-gray-600 font-bold text-sm hover:bg-emerald-50 transition-all">Raket</button>
            <button class="px-5 py-2 rounded-full bg-white border border-gray-200 text-gray-600 font-bold text-sm hover:bg-emerald-50 transition-all">Fitness</button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            
            <div class="group bg-white rounded-[2.5rem] p-4 border border-gray-100 card-shadow hover:border-emerald-300 transition-all duration-300">
                <div class="relative h-48 w-full bg-gray-100 rounded-[2rem] overflow-hidden mb-4">
                    <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-emerald-700 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-tighter shadow-sm z-10">Kondisi: Baik</span>
                    <div class="w-full h-full flex items-center justify-center text-gray-300 group-hover:scale-110 transition-transform duration-500">
                        <i class="fas fa-basketball-ball fa-5x"></i>
                    </div>
                </div>
                <div class="px-2 pb-2">
                    <p class="text-xs font-bold text-emerald-500 uppercase tracking-widest mb-1">Basket</p>
                    <h3 class="text-lg font-extrabold text-gray-900 leading-tight mb-3">Spalding TF-1000 Legacy</h3>
                    
                    <div class="flex items-center justify-between py-3 border-t border-gray-50">
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase leading-none">Stok Tersedia</p>
                            <p class="text-lg font-black text-gray-900">8 <span class="text-xs font-medium text-gray-400">/ 12</span></p>
                        </div>
                        <div class="flex gap-2">
                            <button class="w-10 h-10 rounded-xl bg-gray-50 text-gray-400 hover:bg-blue-50 hover:text-blue-600 transition-all">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="w-10 h-10 rounded-xl bg-gray-50 text-gray-400 hover:bg-rose-50 hover:text-rose-600 transition-all">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="group bg-white rounded-[2.5rem] p-4 border border-gray-100 card-shadow hover:border-emerald-300 transition-all duration-300">
                <div class="relative h-48 w-full bg-gray-100 rounded-[2rem] overflow-hidden mb-4">
                    <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-orange-600 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-tighter shadow-sm z-10">Kondisi: Lecet</span>
                    <div class="w-full h-full flex items-center justify-center text-gray-300 group-hover:scale-110 transition-transform duration-500">
                        <i class="fas fa-table-tennis fa-5x"></i>
                    </div>
                </div>
                <div class="px-2 pb-2">
                    <p class="text-xs font-bold text-emerald-500 uppercase tracking-widest mb-1">Badminton</p>
                    <h3 class="text-lg font-extrabold text-gray-900 leading-tight mb-3">Yonex Astrox 88D Pro</h3>
                    
                    <div class="flex items-center justify-between py-3 border-t border-gray-50">
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase leading-none">Stok Tersedia</p>
                            <p class="text-lg font-black text-gray-900">0 <span class="text-xs font-medium text-gray-400">/ 5</span></p>
                        </div>
                        <span class="text-[10px] font-black bg-rose-100 text-rose-600 px-2 py-1 rounded-md uppercase">Kosong</span>
                    </div>
                </div>
            </div>

            <div class="group bg-white rounded-[2.5rem] p-4 border border-gray-100 card-shadow hover:border-emerald-300 transition-all duration-300">
                <div class="relative h-48 w-full bg-gray-100 rounded-[2rem] overflow-hidden mb-4">
                    <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-emerald-700 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-tighter shadow-sm z-10">Kondisi: Baru</span>
                    <div class="w-full h-full flex items-center justify-center text-gray-300 group-hover:scale-110 transition-transform duration-500">
                        <i class="fas fa-dumbbell fa-5x"></i>
                    </div>
                </div>
                <div class="px-2 pb-2">
                    <p class="text-xs font-bold text-emerald-500 uppercase tracking-widest mb-1">Fitness</p>
                    <h3 class="text-lg font-extrabold text-gray-900 leading-tight mb-3">Dumbbell Set 10KG Rubber</h3>
                    
                    <div class="flex items-center justify-between py-3 border-t border-gray-50">
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase leading-none">Stok Tersedia</p>
                            <p class="text-lg font-black text-gray-900">15 <span class="text-xs font-medium text-gray-400">/ 15</span></p>
                        </div>
                        <div class="flex gap-2">
                            <button class="w-10 h-10 rounded-xl bg-gray-50 text-gray-400 hover:bg-blue-50 hover:text-blue-600 transition-all">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="w-10 h-10 rounded-xl bg-gray-50 text-gray-400 hover:bg-rose-50 hover:text-rose-600 transition-all">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </main>

</div>

</body>
</html>