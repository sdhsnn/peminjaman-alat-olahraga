<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Peminjaman | SportRent</title>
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
                <a href="/peminjam/dashboard" class="text-xs font-black uppercase tracking-widest text-emerald-100/50 hover:text-white transition-all">Katalog</a>
                <a href="/peminjam/pengajuan" class="text-xs font-black uppercase tracking-widest text-emerald-400 border-b-2 border-emerald-400 pb-1">Ajukan Pinjam</a>
                <a href="/peminjam/pengembalian" class="text-xs font-black uppercase tracking-widest text-emerald-100/50 hover:text-white transition-all">Pinjaman Saya</a>
            </div>
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center font-black shadow-lg">R</div>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-6 py-12">
        
        <a href="/peminjam/katalog" class="inline-flex items-center gap-2 text-xs font-black text-emerald-600 uppercase tracking-widest mb-6 hover:gap-3 transition-all">
            <i class="fas fa-arrow-left"></i> Kembali ke Katalog
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1">
                <div class="bg-white rounded-[2.5rem] p-6 border border-slate-100 shadow-sm sticky top-28">
                    <div class="bg-slate-50 rounded-[2rem] aspect-square mb-6 flex items-center justify-center overflow-hidden">
                        <i class="fas fa-basketball-ball text-orange-500/20 text-7xl rotate-12"></i>
                    </div>
                    <p class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest mb-1 text-center">Detail Alat</p>
                    <h3 class="text-lg font-black text-slate-900 uppercase italic tracking-tighter text-center leading-tight">Spalding TF-1000 Legacy</h3>
                    <div class="mt-6 space-y-3 border-t border-slate-50 pt-6">
                        <div class="flex justify-between text-[10px] font-bold uppercase italic">
                            <span class="text-slate-400">Tersedia</span>
                            <span class="text-slate-900">12 Unit</span>
                        </div>
                        <div class="flex justify-between text-[10px] font-bold uppercase italic">
                            <span class="text-slate-400">Kondisi</span>
                            <span class="text-emerald-600 underline">Sangat Baik</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white rounded-[2.5rem] p-10 border border-slate-100 shadow-xl relative overflow-hidden">
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-emerald-500/5 rounded-full blur-3xl"></div>
                    
                    <h2 class="text-2xl font-black text-slate-900 uppercase italic tracking-tighter mb-8">Formulir <span class="text-emerald-500">Peminjaman</span></h2>

                    <form action="#" method="POST" class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] ml-1">Jumlah Pinjam (Unit)</label>
                            <div class="relative">
                                <i class="fas fa-layer-group absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                                <input type="number" min="1" max="12" placeholder="Contoh: 2" 
                                       class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-semibold text-sm">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] ml-1">Tgl Pinjam</label>
                                <input type="date" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-semibold text-sm">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] ml-1">Tgl Kembali</label>
                                <input type="date" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-semibold text-sm">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] ml-1">Tujuan Peminjaman</label>
                            <textarea rows="3" placeholder="Contoh: Latihan rutin tim basket sore ini..." 
                                      class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-semibold text-sm"></textarea>
                        </div>

                        <div class="bg-emerald-50 p-4 rounded-2xl border border-emerald-100 flex gap-3">
                            <i class="fas fa-info-circle text-emerald-500 mt-1"></i>
                            <p class="text-[10px] text-emerald-700 font-bold leading-relaxed uppercase italic">
                                Permintaan akan diverifikasi oleh petugas lapangan. Pastikan data benar sebelum mengirim.
                            </p>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full bg-[#062c21] hover:bg-emerald-800 text-white font-black py-4 rounded-2xl shadow-xl shadow-emerald-900/20 transition-all active:scale-95 text-xs tracking-[0.2em] uppercase">
                                KIRIM PERMINTAAN PINJAM
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

</body>
</html>