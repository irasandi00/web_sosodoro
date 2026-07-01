<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Peneliti - DIKLIT SOSODORO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-emerald-50 via-slate-100 to-emerald-100 relative overflow-hidden">

    <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-emerald-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>

    <div class="max-w-md w-full mx-4 relative z-10">
        <div class="bg-white/90 backdrop-blur-xl p-10 rounded-[2.5rem] shadow-[0_20px_50px_rgba(8,_112,_184,_0.07)] border border-white">

            <div class="text-center mb-8">
                <div class="mx-auto w-14 h-14 bg-emerald-600 rounded-full flex items-center justify-center text-white font-black text-2xl shadow-lg shadow-emerald-200 mb-3 border-4 border-white">
                    S
                </div>
                <h1 class="text-xl font-extrabold leading-none text-slate-900 uppercase tracking-tight">DIKLIT <span class="text-emerald-600">SOSODORO</span></h1>
                <p class="text-[9px] text-slate-500 font-bold tracking-[0.15em] uppercase mt-1 mb-6 pb-6 border-b border-slate-100">RSUD Dr. R. Sosodoro Djatikoesoemo</p>

                <h2 class="text-2xl font-black text-slate-800 tracking-tight">Selamat Datang</h2>
                <p class="text-sm text-slate-500 font-medium mt-1">Silakan masuk ke akun Anda</p>
            </div>

            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-100 text-emerald-600 px-4 py-3 rounded-2xl text-sm font-bold text-center">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-100 text-red-600 px-4 py-3 rounded-2xl text-sm font-bold text-center">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf

                <div class="space-y-2">
                    <label for="username" class="text-xs font-bold text-slate-700 uppercase tracking-wider ml-1">Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <input id="username" name="username" type="text" required class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all placeholder:text-slate-400 font-medium" placeholder="Masukkan username Anda">
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="password" class="text-xs font-bold text-slate-700 uppercase tracking-wider ml-1">Password (NIP)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <input id="password" name="password" type="password" required class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all placeholder:text-slate-400 font-medium" placeholder="Masukkan NIP Anda">
                    </div>
                </div>

                <button type="submit" class="w-full py-4 px-4 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-2xl shadow-lg shadow-emerald-200 transition-all transform hover:-translate-y-1 uppercase tracking-widest mt-4">
                    Masuk ke Sistem
                </button>
            </form>

            <p class="text-center text-sm text-slate-500 mt-8 font-medium">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-emerald-600 hover:text-emerald-700 font-bold hover:underline transition">Daftar Peneliti Baru</a>
            </p>
        </div>

        <div class="text-center mt-6">
            <a href="/" class="text-xs font-bold text-slate-400 hover:text-slate-600 uppercase tracking-widest transition flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>
