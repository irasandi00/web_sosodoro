<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Dokumen - DIKLIT SOSODORO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 flex h-screen overflow-hidden text-slate-800">

    <aside class="w-64 bg-[#0f172a] text-white flex flex-col h-screen flex-shrink-0 z-20">
        <div class="p-8 pb-6">
            <h1 class="text-emerald-400 font-black text-2xl tracking-tight uppercase">ADMIN DIKLIT</h1>
            <p class="text-[10px] text-slate-400 font-bold tracking-[0.15em] mt-1 uppercase">RSUD Sosodoro</p>
        </div>

        <nav class="flex-1 px-4 space-y-2 mt-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 text-slate-400 hover:text-white hover:bg-slate-800 px-4 py-3.5 rounded-xl font-semibold text-sm transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>

            <a href="#" class="flex items-center gap-3 bg-emerald-500 text-white px-4 py-3.5 rounded-xl font-bold text-sm transition shadow-lg shadow-emerald-500/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Kelola Dokumen
            </a>

            <a href="{{ route('admin.surat') }}" class="flex items-center gap-3 text-slate-400 hover:text-white hover:bg-slate-800 px-4 py-3.5 rounded-xl font-semibold text-sm transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"></path></svg>
                File Surat Resmi
            </a>
        </nav>

        <div class="p-6">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-3 text-red-400 hover:text-red-300 font-bold text-sm transition">
                    <div class="w-2 h-6 bg-red-500 rounded-full"></div>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-y-auto relative z-10">

        <header class="h-24 px-10 flex items-center justify-between flex-shrink-0">
            <h2 class="text-xl font-bold text-slate-900">Kelola Dokumen</h2>
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="text-sm font-bold text-slate-900">Administrator</p>
                    <p class="text-[10px] text-slate-400 font-bold tracking-widest uppercase">ONLINE</p>
                </div>
                <div class="w-10 h-10 rounded-full border-2 border-emerald-400 bg-emerald-50"></div>
            </div>
        </header>

        <div class="px-10 pb-10">

            @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-600 px-4 py-3 rounded-xl font-bold text-sm">
                {{ session('success') }}
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex flex-col justify-center">
                    <h3 class="text-[11px] font-black text-slate-400 tracking-widest uppercase mb-2">Total Dokumen</h3>
                    <div class="flex items-baseline gap-3">
                        <span class="text-4xl font-black text-slate-800">{{ $submissions->count() }}</span>
                        <span class="text-xs font-bold text-emerald-500">Berkas di Sistem</span>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex flex-col justify-center">
                    <h3 class="text-[11px] font-black text-slate-400 tracking-widest uppercase mb-2">Perlu Diproses</h3>
                    <div class="flex items-baseline gap-2">
                        <span class="text-4xl font-black text-slate-800">{{ $submissions->where('status', 'pending')->count() }}</span>
                        <span class="text-xs font-bold text-yellow-500">Menunggu Review</span>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex flex-col justify-center">
                    <h3 class="text-[11px] font-black text-slate-400 tracking-widest uppercase mb-2">Telah Disetujui</h3>
                    <div class="flex items-baseline gap-2">
                        <span class="text-4xl font-black text-slate-800">{{ $submissions->where('status', 'selesai')->count() }}</span>
                        <span class="text-xs font-bold text-blue-500">Selesai</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-50 flex justify-between items-center">
                    <h3 class="text-sm font-black text-slate-800 tracking-widest uppercase">Daftar File Pengajuan (Download & Review)</h3>
                </div>

                <div class="w-full overflow-x-auto pb-4">
                    <table class="w-full text-left border-collapse min-w-[950px]">
                        <thead>
                            <tr class="border-b border-slate-100">
                                <th class="py-4 px-8 text-[10px] font-black text-slate-400 uppercase tracking-widest w-[35%]">Nama File / Pengaju</th>
                                <th class="py-4 px-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">Kategori</th>
                                <th class="py-4 px-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">Waktu Masuk</th>
                                <th class="py-4 px-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                                <th class="py-4 px-8 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Aksi & Proses</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($submissions as $sub)
                            <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition">
                                <td class="py-5 px-8">
                                    <p class="text-sm font-bold text-slate-800 mb-1 line-clamp-1" title="{{ $sub->judul_penelitian }}">{{ $sub->judul_penelitian }}</p>
                                    <p class="text-[11px] font-semibold text-slate-500 mb-2">Oleh: {{ $sub->nama_lengkap }} ({{ $sub->asal_instansi }})</p>

                                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-100 rounded text-[9px] font-bold text-slate-500 uppercase tracking-widest">
                                        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        Akun: {{ $sub->user->username ?? 'Tidak Diketahui' }}
                                    </div>
                                </td>
                                <td class="py-5 px-8">
                                    <span class="text-[11px] font-bold text-slate-600">{{ $sub->jenis_pengajuan }}</span>
                                </td>
                                <td class="py-5 px-8">
                                    <span class="text-xs font-semibold text-slate-500">{{ $sub->created_at->format('d M Y, H:i') }}</span>
                                </td>
                                <td class="py-5 px-8">
                                    @if($sub->status == 'pending')
                                        <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded text-[10px] font-black tracking-widest uppercase">Menunggu</span>
                                    @elseif($sub->status == 'diproses')
                                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded text-[10px] font-black tracking-widest uppercase">Diproses</span>
                                    @elseif($sub->status == 'selesai')
                                        <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded text-[10px] font-black tracking-widest uppercase">Disetujui</span>
                                    @elseif($sub->status == 'ditolak')
                                        <span class="px-3 py-1 bg-red-100 text-red-700 rounded text-[10px] font-black tracking-widest uppercase">Ditolak</span>
                                    @endif
                                </td>
                                <td class="py-5 px-8 text-center">
                                    <button onclick="openModal('modal-{{ $sub->id }}')" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg text-xs font-bold transition shadow-sm">
                                        Review & Proses
                                    </button>
                                </td>
                            </tr>

                            <div id="modal-{{ $sub->id }}" class="fixed inset-0 bg-slate-900/60 hidden z-50 flex items-center justify-center backdrop-blur-sm opacity-0 transition-opacity duration-300">
                                <div class="bg-white w-full max-w-3xl max-h-[90vh] overflow-y-auto rounded-[2rem] shadow-2xl transform scale-95 transition-transform duration-300 text-left">

                                    <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center sticky top-0 bg-white/90 backdrop-blur-md z-10">
                                        <h2 class="text-lg font-black text-slate-800 uppercase tracking-tight">Detail Pengajuan & Proses ACC</h2>
                                        <button onclick="closeModal('modal-{{ $sub->id }}')" class="text-slate-400 hover:text-red-500 bg-slate-100 hover:bg-red-50 w-8 h-8 rounded-full flex items-center justify-center transition">✕</button>
                                    </div>

                                    <div class="p-8">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                                            <div>
                                                <h3 class="text-xs font-black text-emerald-600 tracking-widest uppercase mb-4 border-b pb-2">Identitas & Akun</h3>
                                                <div class="space-y-3 text-sm">
                                                    <div><span class="text-slate-500 block text-[10px] uppercase font-bold">Nama di Formulir</span><p class="font-bold text-slate-800">{{ $sub->nama_lengkap }}</p></div>
                                                    <div><span class="text-slate-500 block text-[10px] uppercase font-bold">Asal Instansi/Universitas</span><p class="font-semibold text-slate-700">{{ $sub->asal_instansi }}</p></div>

                                                    <div class="bg-slate-50 p-3 rounded-lg border border-slate-100 mt-3">
                                                        <span class="text-slate-500 block text-[9px] uppercase font-bold mb-1">Daftar Melalui Akun:</span>
                                                        <div class="flex items-center gap-2">
                                                            <div class="w-6 h-6 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center">
                                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                                            </div>
                                                            <div>
                                                                <p class="font-bold text-emerald-700 text-xs">{{ $sub->user->username ?? 'User Dihapus' }}</p>
                                                                <p class="text-[9px] text-slate-500 font-bold uppercase tracking-widest">NIP: {{ $sub->user->nip ?? '-' }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <h3 class="text-xs font-black text-blue-600 tracking-widest uppercase mb-4 border-b pb-2">Informasi Kontak</h3>
                                                <div class="space-y-3 text-sm">
                                                    <div><span class="text-slate-500 block text-[10px] uppercase font-bold">No WhatsApp / Telp</span><p class="font-bold text-slate-800">{{ $sub->no_telp }}</p></div>
                                                    <div><span class="text-slate-500 block text-[10px] uppercase font-bold">Email Aktif</span><p class="font-semibold text-slate-700">{{ $sub->email }}</p></div>
                                                    <div><span class="text-slate-500 block text-[10px] uppercase font-bold">Waktu Submit</span><p class="font-semibold text-slate-700">{{ $sub->created_at->format('d F Y - H:i') }} WIB</p></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 mb-8">
                                            <div class="mb-4">
                                                <span class="px-3 py-1 bg-white border border-slate-200 text-slate-600 rounded-md text-[10px] font-black tracking-widest uppercase shadow-sm">
                                                    Kategori: {{ $sub->jenis_pengajuan }}
                                                </span>
                                            </div>
                                            <span class="text-slate-500 block text-[10px] uppercase font-bold mb-1">Judul Penelitian:</span>
                                            <p class="font-bold text-slate-800 leading-relaxed">{{ $sub->judul_penelitian }}</p>
                                        </div>

                                        <div class="flex flex-col md:flex-row gap-6 items-end justify-between border-t border-slate-100 pt-8">
                                            <div class="w-full md:w-auto">
                                                <span class="text-slate-500 block text-[10px] uppercase font-bold mb-2">Dokumen Terlampir</span>
                                                <a href="{{ asset('storage/' . $sub->file_path) }}" target="_blank" class="inline-flex items-center justify-center gap-2 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 px-6 py-3 rounded-xl text-sm font-bold transition w-full shadow-sm">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                    Buka / Unduh File Berkas
                                                </a>
                                            </div>

                                            <form action="{{ route('admin.dokumen.status', $sub->id) }}" method="POST" class="w-full md:w-auto flex gap-3 items-end">
                                                @csrf
                                                <div class="flex-1">
                                                    <label class="text-slate-500 block text-[10px] uppercase font-bold mb-2">Tindakan / Ubah Status</label>
                                                    <select name="status" class="w-full bg-white border border-slate-300 text-slate-900 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-3 font-bold cursor-pointer shadow-sm">
                                                        <option value="pending" {{ $sub->status == 'pending' ? 'selected' : '' }}>Menunggu (Pending)</option>
                                                        <option value="diproses" {{ $sub->status == 'diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                                                        <option value="selesai" {{ $sub->status == 'selesai' ? 'selected' : '' }}>Disetujui / Selesai (ACC)</option>
                                                        <option value="ditolak" {{ $sub->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                                    </select>
                                                </div>
                                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl text-sm font-bold transition shadow-lg shadow-emerald-200 h-[46px]">
                                                    Simpan Status
                                                </button>
                                            </form>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr>
                                <td colspan="5" class="py-16 text-center">
                                    <div class="text-slate-300 text-4xl mb-4">📂</div>
                                    <p class="text-sm font-bold text-slate-500">Belum ada file pengajuan yang diunggah.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

    <script>
        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            const modalContent = modal.children[0];
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modalContent.classList.remove('scale-95');
                modalContent.classList.add('scale-100');
            }, 10);
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            const modalContent = modal.children[0];
            modal.classList.add('opacity-0');
            modalContent.classList.remove('scale-100');
            modalContent.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }
    </script>
</body>
</html>
