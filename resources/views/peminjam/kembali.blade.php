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
<body class="bg-slate-50">

    <nav class="bg-[#062c21] text-white sticky top-0 z-50 shadow-xl border-b border-emerald-900/30">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="bg-emerald-500 p-2 rounded-lg rotate-3 shadow-lg">
                    <i class="fas fa-running text-white"></i>
                </div>
                <span class="text-xl font-black italic tracking-tighter uppercase">SPORT<span class="text-emerald-400">RENT</span></span>
            </div>
            <div class="hidden md:flex items-center gap-8">
                <a href="/peminjam/dashboard" class="text-xs font-black uppercase tracking-widest text-emerald-100/50 hover:text-white transition-all">Katalog</a>
                <a href="/peminjam/pengajuan" class="text-xs font-black uppercase tracking-widest text-emerald-400 border-b-2 border-emerald-400 pb-1">Pengembalian</a>
                <a href="/peminjam/pengembalian" class="text-xs font-black uppercase tracking-widest text-emerald-100/50 hover:text-white transition-all">Riwayat</a>
            </div>
            <div class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center font-black shadow-lg">R</div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-6 py-12">
        
        <div class="mb-10">
            <h1 class="text-3xl font-black text-slate-900 italic uppercase tracking-tighter">Pengembalian <span class="text-emerald-600">Alat</span></h1>
            <p class="text-slate-500 text-sm font-medium mt-1 uppercase tracking-widest text-[10px]">Pilih alat yang ingin Anda serahkan kembali ke petugas</p>
        </div>

        <div class="grid grid-cols-1 gap-6">
            
            <div class="bg-white rounded-[2.5rem] p-6 border border-slate-100 shadow-sm hover:shadow-xl transition-all group">
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <div class="w-32 h-32 bg-slate-50 rounded-[2rem] flex items-center justify-center shrink-0 relative overflow-hidden">
                        <i class="fas fa-basketball-ball text-orange-500/20 text-5xl rotate-12 group-hover:scale-110 transition-transform"></i>
                        <div class="absolute bottom-3 bg-emerald-100 text-emerald-700 text-[8px] font-black px-2 py-0.5 rounded-full uppercase italic">Aktif</div>
                    </div>

                    <div class="flex-1 text-center md:text-left">
                        <p class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest mb-1">Basket</p>
                        <h3 class="text-xl font-black text-slate-900 uppercase italic tracking-tighter leading-tight">Spalding TF-1000 Legacy</h3>
                        <div class="mt-4 flex flex-wrap justify-center md:justify-start gap-6">
                            <div>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Jumlah</p>
                                <p class="text-sm font-black text-slate-900 uppercase italic">2 Unit</p>
                            </div>
                            <div>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Tgl Pinjam</p>
                                <p class="text-sm font-black text-slate-900 uppercase italic">01 Apr 2026</p>
                            </div>
                            <div>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest text-rose-400">Batas Kembali</p>
                                <p class="text-sm font-black text-rose-500 uppercase italic">03 Apr 2026</p>
                            </div>
                        </div>
                    </div>

                    <div class="shrink-0 w-full md:w-auto">
                        <button class="w-full md:w-auto bg-[#062c21] hover:bg-emerald-800 text-white font-black px-8 py-4 rounded-2xl shadow-xl shadow-emerald-900/20 transition-all active:scale-95 text-[10px] tracking-[0.2em] uppercase">
                            KEMBALIKAN SEKARANG
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] p-6 border border-slate-100 shadow-sm hover:shadow-xl transition-all group">
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <div class="w-32 h-32 bg-slate-50 rounded-[2rem] flex items-center justify-center shrink-0 relative overflow-hidden">
                        <i class="fas fa-table-tennis text-blue-500/20 text-5xl -rotate-12 group-hover:scale-110 transition-transform"></i>
                        <div class="absolute bottom-3 bg-emerald-100 text-emerald-700 text-[8px] font-black px-2 py-0.5 rounded-full uppercase italic">Aktif</div>
                    </div>

                    <div class="flex-1 text-center md:text-left">
                        <p class="text-[10px] font-bold text-blue-500 uppercase tracking-widest mb-1">Badminton</p>
                        <h3 class="text-xl font-black text-slate-900 uppercase italic tracking-tighter leading-tight">Raket Yonex Astrox</h3>
                        <div class="mt-4 flex flex-wrap justify-center md:justify-start gap-6">
                            <div>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Jumlah</p>
                                <p class="text-sm font-black text-slate-900 uppercase italic">1 Unit</p>
                            </div>
                            <div>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Tgl Pinjam</p>
                                <p class="text-sm font-black text-slate-900 uppercase italic">02 Apr 2026</p>
                            </div>
                            <div>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest text-emerald-400">Batas Kembali</p>
                                <p class="text-sm font-black text-emerald-600 uppercase italic">05 Apr 2026</p>
                            </div>
                        </div>
                    </div>

                    <div class="shrink-0 w-full md:w-auto">
                        <button class="w-full md:w-auto bg-[#062c21] hover:bg-emerald-800 text-white font-black px-8 py-4 rounded-2xl shadow-xl shadow-emerald-900/20 transition-all active:scale-95 text-[10px] tracking-[0.2em] uppercase">
                            KEMBALIKAN SEKARANG
                        </button>
                    </div>
                </div>
            </div>

        </div>

        </main>

    <footer class="max-w-5xl mx-auto px-6 pb-12">
        <div class="bg-orange-50 p-6 rounded-[2rem] border border-orange-100 flex items-start gap-4">
            <div class="bg-orange-500 text-white p-2 rounded-lg text-xs italic shadow-lg"><i class="fas fa-exclamation-triangle"></i></div>
            <div>
                <p class="text-[10px] font-black text-orange-700 uppercase tracking-[0.1em] mb-1 italic leading-none">PENTING</p>
                <p class="text-[10px] text-orange-600 font-bold leading-relaxed uppercase italic">
                    Setelah klik "Kembalikan", mohon segera temui petugas di gudang alat untuk melakukan pengecekan fisik dan validasi akhir.
                </p>
            </div>
        </div>
    </footer>

</body>
</html>