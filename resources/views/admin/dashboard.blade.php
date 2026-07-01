<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - DIKLIT SOSODORO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 flex h-screen overflow-hidden text-slate-800">

    <aside class="w-64 bg-[#0f172a] text-white flex flex-col h-screen flex-shrink-0">
        <div class="p-8 pb-6">
            <h1 class="text-emerald-400 font-black text-2xl tracking-tight uppercase">ADMIN DIKLIT</h1>
            <p class="text-[10px] text-slate-400 font-bold tracking-[0.15em] mt-1 uppercase">RSUD Sosodoro</p>
        </div>

        <nav class="flex-1 px-4 space-y-2 mt-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 bg-emerald-500 text-white px-4 py-3.5 rounded-xl font-bold text-sm transition shadow-lg shadow-emerald-500/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>
            <a href="{{ route('admin.dokumen') }}" class="flex items-center gap-3 text-slate-400 hover:text-white hover:bg-slate-800 px-4 py-3.5 rounded-xl font-semibold text-sm transition">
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

    <main class="flex-1 flex flex-col h-screen overflow-y-auto">
        <header class="h-24 px-10 flex items-center justify-between flex-shrink-0">
            <h2 class="text-xl font-bold text-slate-900">Dashboard</h2>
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
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
                    <h3 class="text-xs font-black text-slate-400 tracking-widest uppercase mb-4">Antrean Akun</h3>
                    <div class="flex items-baseline gap-2">
                        <span class="text-5xl font-black text-slate-800">{{ $pendingUsers->count() }}</span>
                        <span class="text-xs font-bold text-emerald-500">Menunggu Disetujui</span>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
                    <h3 class="text-xs font-black text-slate-400 tracking-widest uppercase mb-4">Peneliti Aktif</h3>
                    <div class="flex items-baseline gap-2">
                        <span class="text-5xl font-black text-slate-800">{{ $activeUsers->count() }}</span>
                        <span class="text-xs font-bold text-blue-500">Terdaftar di Sistem</span>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
                    <h3 class="text-xs font-black text-slate-400 tracking-widest uppercase mb-4">Status Server</h3>
                    <div class="flex items-center gap-2 mt-2">
                        <div class="w-3 h-3 bg-emerald-500 rounded-full animate-pulse"></div>
                        <span class="text-xl font-black text-emerald-600 uppercase">AKTIF</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden mb-8">
                <div class="px-8 py-6 border-b border-slate-50 flex justify-between items-center bg-yellow-50/50">
                    <h3 class="text-sm font-black text-slate-800 tracking-widest uppercase">Daftar Antrean Registrasi</h3>
                </div>
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100">
                                <th class="py-4 px-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">Username / Peneliti</th>
                                <th class="py-4 px-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">NIP / Identitas</th>
                                <th class="py-4 px-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                                <th class="py-4 px-8 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingUsers as $user)
                            <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition">
                                <td class="py-5 px-8"><span class="text-sm font-bold text-slate-800">{{ $user->username }}</span></td>
                                <td class="py-5 px-8"><span class="text-sm font-semibold text-slate-500">{{ $user->nip }}</span></td>
                                <td class="py-5 px-8"><span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-md text-[10px] font-black tracking-widest uppercase">Tertunda</span></td>
                                <td class="py-5 px-8 text-right">
                                    <form action="{{ route('admin.approve', $user->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition">Setujui</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-12 text-center">
                                    <div class="text-slate-300 text-4xl mb-3">📭</div>
                                    <p class="text-sm font-bold text-slate-500">Tidak ada antrean pendaftaran saat ini.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-50 flex justify-between items-center bg-emerald-50/50">
                    <h3 class="text-sm font-black text-slate-800 tracking-widest uppercase">Daftar Peneliti Aktif (Monitoring)</h3>
                </div>
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100">
                                <th class="py-4 px-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">Username / Peneliti</th>
                                <th class="py-4 px-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">NIP / Identitas</th>
                                <th class="py-4 px-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">Bergabung Pada</th>
                                <th class="py-4 px-8 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activeUsers as $user)
                            <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition">
                                <td class="py-5 px-8"><span class="text-sm font-bold text-slate-800">{{ $user->username }}</span></td>
                                <td class="py-5 px-8"><span class="text-sm font-semibold text-slate-500">{{ $user->nip }}</span></td>
                                <td class="py-5 px-8"><span class="text-sm font-semibold text-slate-500">{{ $user->updated_at->format('d M Y') }}</span></td>
                                <td class="py-5 px-8 text-right"><span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-md text-[10px] font-black tracking-widest uppercase">Aktif</span></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-12 text-center">
                                    <div class="text-slate-300 text-4xl mb-3">👥</div>
                                    <p class="text-sm font-bold text-slate-500">Belum ada akun peneliti yang aktif di sistem.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
