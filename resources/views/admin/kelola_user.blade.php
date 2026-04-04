<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User | SportRent</title>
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
            <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all text-emerald-100/70 hover:text-white">
                <i class="fas fa-chart-pie w-5"></i> Dashboard
            </a>
            <a href="/admin/users" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-600 shadow-lg shadow-emerald-900/20 text-white transition-all">
                <i class="fas fa-user-friends w-5"></i> Member Atlet
            </a>
            <a href="/admin/alat" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all text-emerald-100/70 hover:text-white">
                <i class="fas fa-volleyball-ball w-5"></i> Katalog Alat
            </a>
            
            <div class="pt-6">
                <p class="text-[10px] font-bold text-emerald-500/50 uppercase tracking-[0.2em] mb-4">Transaksi</p>
                <a href="/admin/peminjaman" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all text-emerald-100/70 hover:text-white mb-2">
                    <i class="fas fa-calendar-plus w-5"></i> Sewa Alat
                </a>
                <a href="/admin/pengembalian" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all text-emerald-100/70 hover:text-white">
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
        
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Database Member Atlet</h1>
                <p class="text-gray-500">Total 1,240 atlet terdaftar di sistem SportRent.</p>
            </div>
            <button onclick="toggleModal('modal-tambah')" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-2xl font-bold flex items-center justify-center gap-2 shadow-lg shadow-emerald-200 transition-all active:scale-95">
                <i class="fas fa-user-plus"></i> Tambah Member Baru
            </button>


        </div>

        <div class="bg-white p-4 rounded-3xl border border-gray-100 shadow-sm flex flex-col md:flex-row gap-4 mb-6">
            <div class="relative flex-1">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" placeholder="Cari berdasarkan nama, email, atau ID atlet..." class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all text-sm">
            </div>
            <select class="bg-gray-50 border border-gray-200 px-6 py-3 rounded-2xl text-sm font-semibold text-gray-600 outline-none focus:ring-2 focus:ring-emerald-500/20">
                <option>Semua Status</option>
                <option>Aktif</option>
                <option>Diblokir</option>
            </select>
        </div>

        <div class="bg-white rounded-[2rem] overflow-hidden border border-gray-100 shadow-sm">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest text-center w-20">ID</th>
                        <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Atlet / Member</th>
                        <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Kontak</th>
                        <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Status</th>
                        <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($users as $user)
                    <tr class="hover:bg-emerald-50/30 transition-colors group">
                        <td class="px-6 py-4 text-center font-bold text-gray-400 group-hover:text-emerald-600 transition-colors">
                            #{{ $loop->iteration }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=10b981&color=fff" class="w-10 h-10 rounded-xl object-cover" alt="Avatar">
                                <div>
                                    <p class="font-bold text-gray-900 leading-none mb-1">{{ $user->name }}</p>
                                    <p class="text-xs text-emerald-600 font-medium tracking-wide uppercase">{{ $user->role }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm font-medium text-gray-700">{{ $user->email }}</p>
                            <p class="text-xs text-gray-400">{{ $user->no_hp ?? 'Tidak ada nomor' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-bold {{ $user->status == 'aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }} uppercase">
                                <span class="w-1.5 h-1.5 rounded-full {{ $user->status == 'aktif' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span> 
                                {{ $user->status ?? 'Aktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <button onclick="openEditModal('{{ $user->id }}', '{{ $user->name }}', '{{ $user->email }}')" title="Edit" class="w-9 h-9 flex items-center justify-center rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                    <i class="fas fa-edit text-xs"></i>
                                </button>
                                
                                <form action="/admin/users/{{ $user->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus member ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus" class="w-9 h-9 flex items-center justify-center rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition-all shadow-sm">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="px-6 py-5 bg-gray-50/50 flex items-center justify-between">
                <p class="text-sm text-gray-500 font-medium">
                    Menampilkan {{ $users->firstItem() }} sampai {{ $users->lastItem() }} 
                    dari {{ $users->total() }} Member
                </p>

                <div class="flex gap-2">
                    @if ($users->onFirstPage())
                        <span class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-300 cursor-not-allowed">
                            Kembali
                        </span>
                    @else
                        <a href="{{ $users->previousPageUrl() }}" class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-900 hover:border-emerald-500 hover:text-emerald-600 transition-all shadow-sm">
                            Kembali
                        </a>
                    @endif

                    @if ($users->hasMorePages())
                        <a href="{{ $users->nextPageUrl() }}" class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-900 hover:border-emerald-500 hover:text-emerald-600 transition-all shadow-sm">
                            Selanjutnya
                        </a>
                    @else
                        <span class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-300 cursor-not-allowed">
                            Selanjutnya
                        </span>
                    @endif
                </div>
            </div>
        </div>

    </main>

</div>

<div id="modal-tambah" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 shadow-2xl">
    <div class="fixed inset-0 bg-[#062c21]/60 backdrop-blur-sm transition-opacity" onclick="toggleModal('modal-tambah')"></div>
    
    <div class="bg-white rounded-[2.5rem] w-full max-w-lg p-10 relative z-10 shadow-2xl transform transition-all">
        <div class="flex justify-between items-start mb-8">
            <h2 class="text-2xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
                Tambah <span class="text-emerald-500 underline decoration-emerald-100">Member</span>
            </h2>
            <button onclick="toggleModal('modal-tambah')" class="text-slate-300 hover:text-rose-500 transition-colors">
                <i class="fas fa-times-circle text-xl"></i>
            </button>
        </div>
        
        <form action="#" method="POST" class="space-y-5">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <div>
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                <input type="text" class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-semibold text-sm">
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Email Atlet</label>
                <input type="email" class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-semibold text-sm">
            </div>
            
            <div class="flex gap-3 pt-6">
                <button type="button" onclick="toggleModal('modal-tambah')" class="flex-1 px-6 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest text-slate-400 hover:bg-slate-50 transition-all">Batal</button>
                <button type="submit" class="flex-[2] bg-[#062c21] text-white px-6 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-emerald-900/20 hover:bg-emerald-800 transition-all">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<div id="modal-edit" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 shadow-2xl">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="toggleModal('modal-edit')"></div>
    
    <div class="bg-white rounded-[2.5rem] w-full max-w-lg p-10 relative z-10 shadow-2xl transform transition-all">
        <div class="flex justify-between items-start mb-8">
            <h2 class="text-2xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
                Edit <span class="text-blue-500 underline decoration-blue-100">Data</span>
            </h2>
            <button onclick="toggleModal('modal-edit')" class="text-slate-300 hover:text-rose-500 transition-colors">
                <i class="fas fa-times-circle text-xl"></i>
            </button>
        </div>
        
        <form action="#" method="POST" class="space-y-5">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="_method" value="PUT">
            <input type="hidden" id="edit-id">
            <div>
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                <input type="text" id="edit-name" class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-semibold text-sm">
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Email</label>
                <input type="email" id="edit-email" class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-semibold text-sm">
            </div>
            
            <div class="flex gap-3 pt-6">
                <button type="button" onclick="toggleModal('modal-edit')" class="flex-1 px-6 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest text-slate-400 hover:bg-slate-50 transition-all">Batal</button>
                <button type="submit" class="flex-[2] bg-blue-600 text-white px-6 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-blue-900/20 hover:bg-blue-700 transition-all">Update Member</button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleModal(modalID) {
        const modal = document.getElementById(modalID);
        // Menambah/menghapus class 'hidden' untuk sembunyi
        // Menambah/menghapus class 'flex' untuk muncul di tengah
        modal.classList.toggle('hidden');
        modal.classList.toggle('flex');
    }

    function openEditModal(id, name, email) {
        document.getElementById('edit-id').value = id;
        document.getElementById('edit-name').value = name;
        document.getElementById('edit-email').value = email;
        toggleModal('modal-edit');
    }
</script>

</body>
</html>