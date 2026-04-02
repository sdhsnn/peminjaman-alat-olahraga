<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persetujuan Pinjam | SportRent</title>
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
            <div class="bg-emerald-500 p-2 rounded-xl rotate-3 shadow-lg shadow-emerald-500/20">
                <i class="fas fa-running text-white text-xl"></i>
            </div>
            <span class="text-xl font-extrabold tracking-tight italic">SPORT<span class="text-emerald-400">RENT</span></span>
        </div>

        <nav class="flex-1 px-6 space-y-2">
            <p class="text-[10px] font-bold text-emerald-500/50 uppercase tracking-[0.2em] mb-4 px-4">Staff Menu</p>
            <a href="/petugas/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 text-emerald-100/70 hover:text-white transition-all">
                <i class="fas fa-chart-pie w-5"></i> Dashboard
            </a>
            <a href="/petugas/persetujuan" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-600 shadow-lg shadow-emerald-900/20 text-white transition-all">
                <i class="fas fa-clipboard-check w-5"></i> Menyetujui Pinjam
            </a>
            <a href="/petugas/pengembalian" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 text-emerald-100/70 hover:text-white transition-all">
                <i class="fas fa-file-import w-5"></i> Menyetujui Kembali
            </a>
            <a href="/petugas/laporan" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 text-emerald-100/70 hover:text-white transition-all">
                <i class="fas fa-print w-5"></i> Cetak Laporan
            </a>
        </nav>

        <div class="p-6 border-t border-emerald-900/50 bg-emerald-950/20">
            <button class="flex items-center justify-center gap-2 w-full bg-orange-500 hover:bg-orange-600 text-white px-4 py-3 rounded-xl transition-all font-bold text-sm">
                <i class="fas fa-power-off"></i> LOGOUT
            </button>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-10">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight italic">Persetujuan Peminjaman</h1>
                <p class="text-gray-500 font-medium uppercase text-[10px] tracking-widest mt-1">Validasi permintaan alat dari atlet</p>
            </div>
            <div class="flex gap-3">
                <div class="bg-emerald-50 px-6 py-3 rounded-2xl border border-emerald-100 shadow-sm">
                    <span class="text-xs font-black text-emerald-700 uppercase tracking-widest">12 Antrean Menunggu</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-lg font-bold text-gray-900 uppercase tracking-tighter italic">Daftar Permintaan</h2>
                <div class="flex gap-2 text-xs font-bold text-gray-400">
                    <span>Terbaru</span>
                    <i class="fas fa-sort-amount-down"></i>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] border-b border-gray-50">
                            <th class="pb-5 px-4 text-center w-16">No</th>
                            <th class="pb-5">Data Atlet</th>
                            <th class="pb-5 text-center">Alat Olahraga</th>
                            <th class="pb-5 text-center">Durasi</th>
                            <th class="pb-5 text-center">Tgl Pengajuan</th>
                            <th class="pb-5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr class="group hover:bg-gray-50/50 transition-all">
                            <td class="py-6 text-center font-bold text-gray-400 text-sm">01</td>
                            <td class="py-6 px-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-[#062c21] rounded-xl flex items-center justify-center text-emerald-400 font-black shadow-lg">B</div>
                                    <div>
                                        <p class="text-sm font-black text-gray-900 uppercase italic">Budi Santos</p>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-0.5">Atlit Futsal</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-6 text-center">
                                <span class="text-xs font-bold text-gray-600 bg-gray-100 px-3 py-1 rounded-lg">Bola Nike Magia (2x)</span>
                            </td>
                            <td class="py-6 text-center font-black text-gray-900 text-xs italic">3 Hari</td>
                            <td class="py-6 text-center text-[10px] font-bold text-gray-400">02 Apr, 08:30</td>
                            <td class="py-6">
                                <div class="flex items-center justify-center gap-2">
                                    <button class="bg-emerald-500 hover:bg-emerald-600 text-white text-[10px] font-black px-5 py-2 rounded-xl transition-all shadow-lg shadow-emerald-100 uppercase tracking-widest">
                                        <i class="fas fa-check mr-1"></i> Setuju
                                    </button>
                                    <button class="bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white px-3 py-2 rounded-xl transition-all border border-rose-100 shadow-sm shadow-rose-100">
                                        <i class="fas fa-times text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr class="group hover:bg-gray-50/50 transition-all">
                            <td class="py-6 text-center font-bold text-gray-400 text-sm">02</td>
                            <td class="py-6 px-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-[#062c21] rounded-xl flex items-center justify-center text-emerald-400 font-black shadow-lg">R</div>
                                    <div>
                                        <p class="text-sm font-black text-gray-900 uppercase italic">Riska Amalia</p>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-0.5">Atlit Badminton</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-6 text-center">
                                <span class="text-xs font-bold text-gray-600 bg-gray-100 px-3 py-1 rounded-lg">Raket Yonex Astrox</span>
                            </td>
                            <td class="py-6 text-center font-black text-gray-900 text-xs italic">1 Hari</td>
                            <td class="py-6 text-center text-[10px] font-bold text-gray-400">02 Apr, 09:15</td>
                            <td class="py-6">
                                <div class="flex items-center justify-center gap-2">
                                    <button class="bg-emerald-500 hover:bg-emerald-600 text-white text-[10px] font-black px-5 py-2 rounded-xl transition-all shadow-lg shadow-emerald-100 uppercase tracking-widest">
                                        <i class="fas fa-check mr-1"></i> Setuju
                                    </button>
                                    <button class="bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white px-3 py-2 rounded-xl transition-all border border-rose-100 shadow-sm shadow-rose-100">
                                        <i class="fas fa-times text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-50 flex items-center justify-between text-xs font-bold text-gray-400 uppercase tracking-tighter italic">
                <p>Menampilkan 10 permintaan terbaru</p>
                <div class="flex gap-4">
                    <button class="hover:text-emerald-500"><i class="fas fa-chevron-left"></i></button>
                    <button class="hover:text-emerald-500"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </div>

    </main>

</div>

</body>
</html>