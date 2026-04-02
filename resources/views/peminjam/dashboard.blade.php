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
    </style>
</head>
<body class="bg-slate-50">

    <nav class="bg-[#062c21] text-white sticky top-0 z-50 shadow-xl">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="bg-emerald-500 p-2 rounded-lg rotate-3 shadow-lg">
                    <i class="fas fa-running text-white"></i>
                </div>
                <span class="text-xl font-black italic tracking-tighter uppercase">SPORT<span class="text-emerald-400">RENT</span></span>
            </div>

            <div class="hidden md:flex items-center gap-8">
                <a href="/peminjam/dashboard" class="text-xs font-black uppercase tracking-widest text-emerald-400 border-b-2 border-emerald-400 pb-1">Katalog</a>
                <a href="/peminjam/pengajuan" class="text-xs font-black uppercase tracking-widest text-emerald-100/50 hover:text-white transition-all">Pinjaman Saya</a>
                <a href="/peminjam/pengembalian" class="text-xs font-black uppercase tracking-widest text-emerald-100/50 hover:text-white transition-all">Riwayat</a>
            </div>

            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-[10px] font-black text-emerald-400 uppercase leading-none">Atlet</p>
                    <p class="text-xs font-bold text-white uppercase tracking-tight">Rian Hidayat</p>
                </div>
                <div class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center font-black shadow-lg border-2 border-emerald-400/20">
                    R
                </div>
                <form method="POST" action="{{ route('logout') }}" class="ml-2">
                    @csrf
                    <button type="submit" class="w-10 h-10 bg-rose-500/10 hover:bg-rose-500 text-rose-500 hover:text-white rounded-xl transition-all flex items-center justify-center">
                        <i class="fas fa-power-off text-sm"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">
        
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
            <div class="max-w-xl">
                <h1 class="text-4xl font-black text-slate-900 leading-none italic uppercase tracking-tighter mb-4">
                    Mau Latihan <span class="text-emerald-600 underline decoration-emerald-200">Apa Hari Ini?</span>
                </h1>
                <p class="text-slate-500 text-sm font-medium">Pilih alat olahraga kualitas terbaik untuk menunjang performa latihanmu.</p>
            </div>
            
            <div class="relative w-full md:w-80 group">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-emerald-500 transition-colors"></i>
                <input type="text" placeholder="Cari raket, bola, sepatu..." 
                       class="w-full pl-12 pr-4 py-3.5 bg-white border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all shadow-sm font-semibold text-sm">
            </div>
        </div>

        <div class="flex gap-3 mb-10 overflow-x-auto pb-2 scrollbar-hide">
            <button class="px-6 py-2 bg-[#062c21] text-white rounded-full text-[10px] font-black uppercase tracking-widest shadow-lg shadow-emerald-900/20">Semua</button>
            <button class="px-6 py-2 bg-white text-slate-400 border border-slate-200 rounded-full text-[10px] font-black uppercase tracking-widest hover:border-emerald-500 hover:text-emerald-500 transition-all">Basket</button>
            <button class="px-6 py-2 bg-white text-slate-400 border border-slate-200 rounded-full text-[10px] font-black uppercase tracking-widest hover:border-emerald-500 hover:text-emerald-500 transition-all">Badminton</button>
            <button class="px-6 py-2 bg-white text-slate-400 border border-slate-200 rounded-full text-[10px] font-black uppercase tracking-widest hover:border-emerald-500 hover:text-emerald-500 transition-all">Futsal</button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            
            <div class="group bg-white rounded-[2.5rem] p-5 border border-slate-100 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                <div class="relative bg-slate-50 rounded-[2rem] aspect-square mb-6 flex items-center justify-center overflow-hidden">
                    <i class="fas fa-basketball-ball text-slate-200 text-8xl rotate-12 group-hover:scale-110 group-hover:text-orange-500/20 transition-all duration-500"></i>
                    <span class="absolute top-4 left-4 bg-emerald-500 text-white text-[10px] font-black px-3 py-1 rounded-full shadow-lg">TERSEDIA</span>
                </div>
                <div class="px-2">
                    <p class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest mb-1">Basket</p>
                    <h3 class="text-lg font-black text-slate-900 uppercase italic tracking-tighter leading-tight mb-4">Spalding TF-1000 Legacy</h3>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase leading-none">Stok</p>
                            <p class="text-sm font-black text-slate-900">12 <span class="text-[10px] text-slate-400 italic">Unit</span></p>
                        </div>
                        <button class="bg-[#062c21] hover:bg-emerald-600 text-white w-12 h-12 rounded-2xl shadow-lg transition-all flex items-center justify-center">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="group bg-white rounded-[2.5rem] p-5 border border-slate-100 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                <div class="relative bg-slate-50 rounded-[2rem] aspect-square mb-6 flex items-center justify-center overflow-hidden">
                    <i class="fas fa-fist-raised text-slate-200 text-8xl -rotate-12 group-hover:scale-110 group-hover:text-rose-500/20 transition-all duration-500"></i>
                    <span class="absolute top-4 left-4 bg-slate-800 text-white text-[10px] font-black px-3 py-1 rounded-full shadow-lg">KOSONG</span>
                </div>
                <div class="px-2">
                    <p class="text-[10px] font-bold text-blue-500 uppercase tracking-widest mb-1">Boxing</p>
                    <h3 class="text-lg font-black text-slate-900 uppercase italic tracking-tighter leading-tight mb-4">Everlast Pro Style Gloves</h3>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase leading-none">Stok</p>
                            <p class="text-sm font-black text-slate-900">0 <span class="text-[10px] text-slate-400 italic">Unit</span></p>
                        </div>
                        <button class="bg-slate-100 text-slate-300 cursor-not-allowed w-12 h-12 rounded-2xl flex items-center justify-center">
                            <i class="fas fa-ban"></i>
                        </button>
                    </div>
                </div>
            </div>

            </div>
    </main>

</body>
</html>