<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Peneliti - DIKLIT SOSODORO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-100 via-emerald-50 to-blue-50 relative overflow-hidden py-10">

    <div class="absolute top-[-10%] right-[-10%] w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
    <div class="absolute bottom-[-10%] left-[-10%] w-96 h-96 bg-emerald-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>

    <div class="max-w-md w-full mx-4 relative z-10">
        <div class="bg-white/95 backdrop-blur-2xl p-10 rounded-[2.5rem] shadow-2xl border border-white">

            <div class="text-center mb-8">
                <div class="mx-auto w-14 h-14 bg-emerald-600 rounded-full flex items-center justify-center text-white font-black text-2xl shadow-lg shadow-emerald-200 mb-3 border-4 border-white">
                    S
                </div>
                <h1 class="text-xl font-extrabold leading-none text-slate-900 uppercase tracking-tight">DIKLIT <span class="text-emerald-600">SOSODORO</span></h1>
                <p class="text-[9px] text-slate-500 font-bold tracking-[0.15em] uppercase mt-1 mb-6 pb-6 border-b border-slate-100">RSUD Dr. R. Sosodoro Djatikoesoemo</p>

                <h2 class="text-2xl font-black text-slate-800 tracking-tight">Buat Akun</h2>
                <p class="text-sm text-slate-500 font-medium mt-1">Daftarkan diri Anda sebagai Peneliti</p>
            </div>

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf

                <div class="space-y-2">
                    <label for="username" class="text-xs font-bold text-slate-700 uppercase tracking-wider ml-1">Username Baru</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <input id="username" name="username" type="text" required class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all placeholder:text-slate-400 font-medium" placeholder="Pilih username Anda">
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="nip" class="text-xs font-bold text-slate-700 uppercase tracking-wider ml-1">Nomor Induk / NIP</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                        </div>
                        <input id="nip" name="nip" type="text" required class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all placeholder:text-slate-400 font-medium" placeholder="Ketik NIP / Nomor Identitas Anda">
                    </div>
                    <div class="flex gap-2 items-start mt-2 px-1">
                        <svg class="w-4 h-4 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-[11px] text-slate-500 leading-tight">NIP ini nantinya akan digunakan sebagai <strong>Password</strong> saat Anda melakukan Login.</p>
                    </div>
                </div>

                <button type="submit" class="w-full py-4 px-4 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-2xl shadow-lg shadow-emerald-200 transition-all transform hover:-translate-y-1 uppercase tracking-widest mt-4">
                    Kirim Pendaftaran
                </button>
            </form>

            <p class="text-center text-sm text-slate-500 mt-8 font-medium">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-emerald-600 font-bold hover:underline transition">Login di sini</a>
            </p>
        </div>
    </div>
</body>
</html>
