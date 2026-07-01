<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - DIKLIT SOSODORO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen flex items-center justify-center bg-[#0f172a] relative overflow-hidden">

    <div class="absolute top-[-20%] left-[-10%] w-96 h-96 bg-emerald-600 rounded-full mix-blend-screen filter blur-[120px] opacity-20 animate-pulse"></div>
    <div class="absolute bottom-[-20%] right-[-10%] w-96 h-96 bg-blue-600 rounded-full mix-blend-screen filter blur-[120px] opacity-20 animate-pulse" style="animation-delay: 2s;"></div>

    <div class="max-w-md w-full mx-4 relative z-10">
        <div class="bg-slate-800/80 backdrop-blur-2xl p-10 rounded-[2.5rem] shadow-2xl border border-slate-700/50">

            <div class="text-center mb-8">
                <div class="mx-auto w-16 h-16 bg-slate-900 rounded-full flex items-center justify-center text-emerald-400 font-black text-3xl shadow-lg mb-4 border border-slate-700">
                    🔒
                </div>
                <h1 class="text-xl font-extrabold leading-none text-white uppercase tracking-tight">ADMIN <span class="text-emerald-500">DIKLIT</span></h1>
                <p class="text-[9px] text-slate-400 font-bold tracking-[0.15em] uppercase mt-1 mb-6 pb-6 border-b border-slate-700/50">RSUD Dr. R. Sosodoro Djatikoesoemo</p>

                <h2 class="text-2xl font-black text-white tracking-tight">Portal Administrator</h2>
                <p class="text-sm text-slate-400 font-medium mt-1">Akses khusus pengelola sistem</p>
            </div>

            @if(session('error'))
                <div class="mb-6 bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-2xl text-sm font-bold text-center flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('admin.login') }}" method="POST" class="space-y-5">
                @csrf

                <div class="space-y-2">
                    <label for="username" class="text-xs font-bold text-slate-300 uppercase tracking-wider ml-1">Username Admin</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <input id="username" name="username" type="text" required class="block w-full pl-11 pr-4 py-3.5 bg-slate-900 border border-slate-700 rounded-2xl text-white text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all placeholder:text-slate-600 font-medium" placeholder="Masukkan username">
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="password" class="text-xs font-bold text-slate-300 uppercase tracking-wider ml-1">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <input id="password" name="password" type="password" required class="block w-full pl-11 pr-4 py-3.5 bg-slate-900 border border-slate-700 rounded-2xl text-white text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all placeholder:text-slate-600 font-medium" placeholder="Masukkan password">
                    </div>
                </div>

                <button type="submit" class="w-full py-4 px-4 bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-bold rounded-2xl shadow-[0_0_20px_rgba(5,_150,_105,_0.2)] transition-all transform hover:-translate-y-1 uppercase tracking-widest mt-6">
                    Masuk ke Sistem
                </button>
            </form>

            <div class="text-center mt-8">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-400 hover:text-white uppercase tracking-widest transition group">
                    <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Login Peneliti
                </a>
            </div>

        </div>
    </div>
</body>
</html>
