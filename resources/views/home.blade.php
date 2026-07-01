<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DIKLIT SOSODORO - RSUD Dr. R. Sosodoro Djatikoesoemo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Smooth transition untuk mobile menu */
        #mobile-menu {
            transition: all 0.3s ease-in-out;
        }
    </style>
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
                        <a href="#home" class="hover:text-emerald-600 transition uppercase">Beranda</a>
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
                <a href="#home" class="mobile-link block px-4 py-3 text-sm font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-600 rounded-xl transition uppercase">Beranda</a>
                <a href="/about" class="mobile-link block px-4 py-3 text-sm font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-600 rounded-xl transition uppercase">Tentang Kami</a>
                <a href="#alur" class="mobile-link block px-4 py-3 text-sm font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-600 rounded-xl transition uppercase">Alur Penelitian</a>

                <div class="pt-4 mt-4 border-t border-slate-100 grid grid-cols-2 gap-3">
                    <a href="{{ route('login') }}" class="text-center py-3 text-sm font-bold text-slate-600 bg-slate-50 rounded-xl">LOGIN</a>
                    <a href="{{ route('register') }}" class="text-center py-3 text-sm font-bold text-white bg-emerald-600 rounded-xl">DAFTAR</a>
                </div>
            </div>
        </div>
    </nav>

    <header id="home" class="relative bg-white pt-24 pb-36 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <div class="text-center">
                <span class="inline-block px-4 py-1.5 mb-8 text-xs font-bold tracking-[0.2em] text-emerald-700 uppercase bg-emerald-50 rounded-full border border-emerald-100">
                    Sistem Layanan Pendidikan & Penelitian
                </span>
                <h1 class="text-5xl md:text-6xl font-black text-slate-900 tracking-tight mb-8">
                    PENGAJUAN PENELITIAN <br>
                    <span class="text-emerald-600">RSUD SOSODORO BOJONEGORO</span>
                </h1>
                <p class="max-w-3xl mx-auto text-lg text-slate-500 leading-relaxed mb-12">
                    Memberikan kemudahan akses bagi peneliti, mahasiswa, dan praktisi kesehatan dalam mengurus perizinan serta administrasi penelitian di lingkungan RSUD Dr. R. Sosodoro Djatikoesoemo Bojonegoro.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-5">
                    <a href="#alur" class="px-10 py-4 bg-emerald-600 text-white font-bold rounded-full shadow-xl shadow-emerald-100 hover:bg-emerald-700 transition transform hover:-translate-y-1">
                        Panduan Pengajuan
                    </a>
                </div>
            </div>
        </div>
        <div class="absolute top-0 left-0 w-full h-full pointer-events-none opacity-40">
            <div class="absolute top-0 right-0 w-96 h-96 bg-emerald-100 rounded-full mix-blend-multiply filter blur-3xl -mr-20 -mt-20"></div>
            <div class="absolute bottom-0 left-0 w-80 h-80 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl -ml-20 -mb-20"></div>
        </div>
    </header>

    <section class="max-w-6xl mx-auto px-4 -mt-16 relative z-20">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="bg-white p-8 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 text-center">
                <div class="text-4xl font-black text-emerald-600 mb-1">200+</div>
                <div class="text-[10px] text-slate-400 font-black uppercase tracking-widest">Penelitian/Thn</div>
            </div>
            <div class="bg-white p-8 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 text-center">
                <div class="text-4xl font-black text-emerald-600 mb-1">15</div>
                <div class="text-[10px] text-slate-400 font-black uppercase tracking-widest">Kerjasama Institusi</div>
            </div>
            <div class="bg-white p-8 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 text-center">
                <div class="text-4xl font-black text-emerald-600 mb-1">A</div>
                <div class="text-[10px] text-slate-400 font-black uppercase tracking-widest">Akreditasi RS</div>
            </div>
            <div class="bg-white p-8 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 text-center">
                <div class="text-4xl font-black text-emerald-600 mb-1">Online</div>
                <div class="text-[10px] text-slate-400 font-black uppercase tracking-widest">Status Layanan</div>
            </div>
        </div>
    </section>

    <section id="about" class="py-32 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex flex-col lg:flex-row items-center gap-20">
                <div class="lg:w-1/2 relative">
                    <div class="relative z-10 rounded-[2rem] overflow-hidden shadow-2xl border-8 border-white">
                        <img src="{{ asset('images/image1.jpeg') }}" alt="Hospital Hall" class="w-full h-full object-cover aspect-square">
                    </div>
                    <div class="absolute -z-10 -bottom-10 -right-10 w-64 h-64 bg-emerald-200 rounded-full blur-3xl opacity-50"></div>
                </div>
                <div class="lg:w-1/2">
                    <h2 class="text-emerald-600 font-black text-sm uppercase tracking-[0.3em] mb-4">Tentang Diklit</h2>
                    <h3 class="text-4xl font-extrabold text-slate-900 mb-8 leading-tight">Mendukung Pengembangan Ilmu Pengetahuan Kedokteran</h3>
                    <p class="text-slate-600 text-lg leading-relaxed mb-8 font-light">
                        Bagian Pendidikan dan Pelatihan (Diklat) RSUD Dr. R. Sosodoro Djatikoesoemo berkomitmen menyediakan fasilitas penelitian yang transparan bagi mahasiswa maupun profesional kesehatan demi kemajuan dunia medis di Bojonegoro.
                    </p>
                    <ul class="space-y-4">
                        <li class="flex items-center gap-4 text-slate-700 font-semibold">
                            <span class="w-6 h-6 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center text-xs">✓</span>
                            Proses perizinan satu pintu
                        </li>
                        <li class="flex items-center gap-4 text-slate-700 font-semibold">
                            <span class="w-6 h-6 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center text-xs">✓</span>
                            Pendampingan pengambilan data penelitian
                        </li>
                        <li class="flex items-center gap-4 text-slate-700 font-semibold">
                            <span class="w-6 h-6 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center text-xs">✓</span>
                            Ketersediaan data medis yang tervalidasi
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="alur" class="py-32 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-20">
                <h2 class="text-3xl font-black text-slate-900 mb-4 uppercase">Mekanisme & Unduh Berkas</h2>
                <div class="h-1.5 w-24 bg-emerald-600 mx-auto rounded-full"></div>
                <p class="mt-4 text-slate-500">Silahkan unduh dokumen pendukung sesuai dengan tahapan pengajuan Anda.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-16 relative">
                <div class="flex flex-col h-full text-center group">
                    <div class="w-20 h-20 bg-slate-50 text-emerald-600 rounded-3xl flex items-center justify-center text-3xl font-black mx-auto mb-8 shadow-sm group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300">01</div>
                    <h4 class="text-xl font-extrabold mb-4 uppercase tracking-tight">Pengajuan Survei</h4>
                    <p class="text-slate-500 leading-relaxed mb-6 flex-grow">Mengajukan proposal pengajuan survei dari institusi masing masing</p>
                </div>

                <div class="flex flex-col h-full text-center group">
                    <div class="w-20 h-20 bg-slate-50 text-emerald-600 rounded-3xl flex items-center justify-center text-3xl font-black mx-auto mb-8 shadow-sm group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300">02</div>
                    <h4 class="text-xl font-extrabold mb-4 uppercase tracking-tight">Izin Penelitian</h4>
                    <p class="text-slate-500 leading-relaxed mb-6 flex-grow">Mengajukan atau mengunggah surat pengantar penelitian</p>
                </div>

                <div class="flex flex-col h-full text-center group">
                    <div class="w-20 h-20 bg-slate-50 text-emerald-600 rounded-3xl flex items-center justify-center text-3xl font-black mx-auto mb-8 shadow-sm group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300">03</div>
                    <h4 class="text-xl font-extrabold mb-4 uppercase tracking-tight">KEPK</h4>
                    <p class="text-slate-500 leading-relaxed mb-6 flex-grow text-sm">Mengkaji protokol penelitian, memberikan ethical clearance (persetujuan etik), serta memonitor pelaksanaan penelitian</p>
                </div>
            </div>
        </div>
    </section>

    <footer id="kontak" class="bg-slate-900 text-slate-400 py-24">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-20">
            <div>
                <div class="flex items-center gap-3 mb-8 text-white">
                    <div class="w-10 h-10 bg-emerald-600 rounded-full flex items-center justify-center font-bold">S</div>
                    <span class="text-xl font-black tracking-tight uppercase">DIKLIT SOSODORO</span>
                </div>
                <p class="text-sm leading-loose opacity-70">
                    RSUD Dr. R. Sosodoro Djatikoesoemo Bojonegoro<br>
                    Jl. Veteran No. 36, Bojonegoro, Jawa Timur.<br>
                    Kode Pos: 62111
                </p>
            </div>
            <div>
                <h5 class="text-white font-black text-sm uppercase tracking-widest mb-8 border-l-4 border-emerald-600 pl-4">Layanan Cepat</h5>
                <ul class="space-y-4 text-sm font-medium">
                    <li><a href="#" class="hover:text-emerald-400 transition">Prosedur Praktik Lapangan</a></li>
                    <li><a href="#" class="hover:text-emerald-400 transition">Formulir Etik Penelitian</a></li>
                    <li><a href="#" class="hover:text-emerald-400 transition">Jadwal Orientasi Mahasiswa</a></li>
                </ul>
            </div>
            <div>
                <h5 class="text-white font-black text-sm uppercase tracking-widest mb-8 border-l-4 border-emerald-600 pl-4">Hubungi Kami</h5>
                <ul class="space-y-4 text-sm font-medium">
                    <li class="flex items-center gap-3">📧 diklat@rsudsosodoro.com</li>
                    <li class="flex items-center gap-3">📞 (0353) 3412133</li>
                    <li class="flex items-center gap-3">🕒 Senin - Jumat (07.30 - 15.30)</li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 mt-24 pt-8 border-t border-slate-800 text-center">
            <p class="text-[10px] font-bold uppercase tracking-[0.4em] opacity-40">&copy; 2026 RSUD Dr. R. Sosodoro Djatikoesoemo Bojonegoro</p>
        </div>
    </footer>

<script>
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');
        const mobileLinks = document.querySelectorAll('.mobile-link');

        menuBtn.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.contains('hidden');

            if (isHidden) {
                mobileMenu.classList.remove('hidden');
                // Ganti icon ke "X"
                menuIcon.setAttribute('d', 'M6 18L18 6M6 6l12 12');
            } else {
                mobileMenu.classList.add('hidden');
                // Ganti icon ke "Hamburger"
                menuIcon.setAttribute('d', 'M4 6h16M4 12h16M4 18h16');
            }
        });

        // Tutup menu saat link diklik
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                menuIcon.setAttribute('d', 'M4 6h16M4 12h16M4 18h16');
            });
        });
    </script>

</body>
</html>
