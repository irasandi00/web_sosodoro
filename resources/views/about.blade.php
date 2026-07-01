@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<main>
    <div class="bg-slate-900 py-16">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-extrabold text-white uppercase tracking-tight">Tentang Kami</h2>
            <div class="flex items-center gap-2 text-emerald-500 text-sm mt-2 font-medium">
                <a href="/">Beranda</a>
                <span>/</span>
                <span class="text-slate-400">Tentang Kami</span>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="flex flex-col lg:flex-row gap-12">

            <aside class="lg:w-1/4">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden sticky top-24">
                    <div class="p-6 bg-slate-50 border-b border-slate-200">
                        <h3 class="font-bold text-slate-800">Menu Utama</h3>
                    </div>
                    <nav class="flex flex-col">
                        <a href="#profil" class="px-6 py-4 text-sm font-semibold border-b border-slate-100 hover:bg-emerald-50 hover:text-emerald-600 transition">Profil</a>
                        <a href="#visi-misi" class="px-6 py-4 text-sm font-semibold border-b border-slate-100 hover:bg-emerald-50 hover:text-emerald-600 transition">Visi & Misi</a>
                        <a href="#struktur" class="px-6 py-4 text-sm font-semibold hover:bg-emerald-50 hover:text-emerald-600 transition">Struktur Organisasi</a>
                    </nav>
                </div>
            </aside>

            <div class="lg:w-3/4 space-y-20">

                <section id="profil" class="scroll-mt-24">
                    <h3 class="text-2xl font-black text-slate-900 mb-6 border-l-4 border-emerald-600 pl-4 uppercase">Profil</h3>
                    <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed space-y-4">
                        <p>Bagian Pendidikan dan Pelatihan (Diklat) RSUD Dr. R. Sosodoro Djatikoesoemo Bojonegoro adalah unit yang bertanggung jawab dalam mengelola seluruh kegiatan pendidikan, pelatihan, serta penelitian kesehatan.</p>
                        <p>Kami menjadi jembatan bagi institusi pendidikan untuk menghasilkan tenaga kesehatan yang kompeten dengan memanfaatkan fasilitas dan kasus medis yang ada di rumah sakit secara etis dan profesional.</p>
                    </div>
                    <img src="https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&q=80&w=1000" class="mt-8 rounded-2xl shadow-md w-full h-80 object-cover" alt="RSUD">
                </section>

                <section id="visi-misi" class="scroll-mt-24 bg-white p-8 md:p-12 rounded-3xl border border-slate-100 shadow-sm">
                    <h3 class="text-2xl font-black text-slate-900 mb-10 border-l-4 border-emerald-600 pl-4 uppercase">Visi & Misi</h3>

                    <div class="grid md:grid-cols-2 gap-12">
                        <div>
                            <h4 class="text-emerald-600 font-bold mb-4 flex items-center gap-2">
                                <span class="p-2 bg-emerald-100 rounded-lg">🎯</span> VISI
                            </h4>
                            <p class="text-slate-600 font-medium italic">"Menjadi pusat pendidikan dan penelitian kesehatan rujukan yang unggul dan berintegritas."</p>
                        </div>
                        <div>
                            <h4 class="text-emerald-600 font-bold mb-4 flex items-center gap-2">
                                <span class="p-2 bg-emerald-100 rounded-lg">🚀</span> MISI
                            </h4>
                            <ul class="text-slate-600 space-y-3 list-decimal pl-4 text-sm">
                                <li>Meningkatkan kualitas SDM melalui pelatihan berkelanjutan.</li>
                                <li>Memfasilitasi riset kesehatan yang berbasis keselamatan pasien.</li>
                                <li>Membangun jejaring kerjasama dengan institusi pendidikan nasional.</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section id="struktur" class="scroll-mt-24">
                    <h3 class="text-2xl font-black text-slate-900 mb-8 border-l-4 border-emerald-600 pl-4 uppercase">Struktur Organisasi</h3>
                    <div class="bg-emerald-50 border-2 border-dashed border-emerald-200 rounded-3xl p-12 text-center text-emerald-700">
                        <div class="text-5xl mb-4">📊</div>
                        <p class="font-bold">Bagan Struktur Organisasi Diklat</p>
                        <p class="text-sm opacity-70 mt-2">Gambar bagan akan ditampilkan di sini atau diunggah melalui admin.</p>
                    </div>
                </section>

            </div>
        </div>
    </div>
</main>
@endsection
