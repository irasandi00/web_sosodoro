<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - DIKLAT SOSODORO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800">
    <nav class="bg-white/95 backdrop-blur-md shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 md:w-12 md:h-12 bg-emerald-600 rounded-full flex items-center justify-center text-white font-bold text-lg md:text-xl shadow-lg border-2 border-white flex-shrink-0">S</div>
                    <div>
                        <h1 class="text-base md:text-lg font-extrabold leading-none text-slate-900 uppercase tracking-tight">DIKLIT <span class="text-emerald-600">SOSODORO</span></h1>
                        <p class="text-[8px] md:text-[10px] text-slate-500 font-bold tracking-[0.1em] md:tracking-[0.15em] uppercase mt-1">RSUD Dr. R. Sosodoro Djatikoesoemo</p>
                    </div>
                </div>

                <div class="hidden md:flex items-center space-x-6 lg:space-x-8">
                    <div class="flex space-x-6 lg:space-x-8 text-xs font-bold text-slate-600 tracking-widest border-r border-slate-200 pr-6 lg:pr-8">
                        <a href="/" class="hover:text-emerald-600 transition uppercase">Beranda</a>
                        <a href="/about" class="hover:text-emerald-600 transition uppercase">Tentang Kami</a>
                        <a href="#alur" class="hover:text-emerald-600 transition uppercase">Alur</a>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('login') }}" class="px-5 py-2 text-xs font-bold text-slate-700 hover:text-emerald-600 transition uppercase tracking-widest">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 bg-emerald-600 text-white text-[10px] lg:text-xs font-bold rounded-full shadow-lg shadow-emerald-100 hover:bg-emerald-700 transition transform hover:-translate-y-0.5 uppercase tracking-widest">
                            Daftar
                        </a>
                    </div>
                </div>

                <div class="md:hidden flex items-center">
                    <button id="menu-btn" class="text-slate-600 hover:text-emerald-600 focus:outline-none">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path id="menu-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-slate-100 shadow-xl">
            <div class="px-4 pt-4 pb-8 space-y-2">
                <a href="/" class="mobile-link block px-4 py-3 text-sm font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-600 rounded-xl transition uppercase">Beranda</a>
                <a href="/about" class="mobile-link block px-4 py-3 text-sm font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-600 rounded-xl transition uppercase">Tentang Kami</a>
                <a href="#alur" class="mobile-link block px-4 py-3 text-sm font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-600 rounded-xl transition uppercase">Alur Penelitian</a>

                <div class="pt-4 mt-4 border-t border-slate-100 grid grid-cols-2 gap-3">
                    <a href="{{ route('login') }}" class="text-center py-3 text-sm font-bold text-slate-600 bg-slate-50 rounded-xl">LOGIN</a>
                    <a href="{{ route('register') }}" class="text-center py-3 text-sm font-bold text-white bg-emerald-600 rounded-xl">DAFTAR</a>
                </div>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="bg-slate-900 text-slate-400 py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-xs tracking-[0.3em] uppercase">&copy; 2026 RSUD Dr. R. Sosodoro Djatikoesoemo Bojonegoro</p>
        </div>
    </footer>
</body>
</html>
