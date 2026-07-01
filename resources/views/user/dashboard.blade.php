@extends('layouts.app')
@section('title', 'Dashboard Peneliti - Pengajuan')

@section('content')
<div class="bg-slate-50 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-black text-slate-800 uppercase tracking-tight">Portal Pengajuan Penelitian</h2>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-white border border-slate-200 text-slate-600 hover:bg-red-50 hover:text-red-600 hover:border-red-200 px-5 py-2 rounded-xl text-xs font-bold transition shadow-sm uppercase tracking-widest">
                    Logout
                </button>
            </form>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">

            <div class="lg:w-1/3 space-y-6">
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 text-center">
                    <div class="w-24 h-24 bg-slate-100 rounded-full mx-auto mb-4 border-4 border-emerald-50 flex items-center justify-center">
                        <svg class="w-12 h-12 text-slate-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 uppercase">{{ auth()->user()->username }}</h3>
                    <p class="text-sm text-emerald-600 font-medium mt-1">NIP: {{ auth()->user()->nip }}</p>

                    <div class="mt-6 pt-6 border-t border-slate-100 flex gap-3 justify-center">
                        <button class="px-6 py-2 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold rounded-full transition shadow-lg shadow-emerald-200">Edit Profil</button>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
                    <h4 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Persyaratan Berkas
                    </h4>
                    <ul class="text-sm text-slate-600 space-y-3 leading-relaxed">
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 font-bold">1.</span>
                            Surat Pengantar dari Institusi/Kampus.
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 font-bold">2.</span>
                            Scan KTP Peneliti Utama.
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 font-bold">3.</span>
                            Proposal Penelitian (Khusus Izin & KEPK).
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 font-bold">4.</span>
                            Curriculum Vitae (CV) Peneliti.
                        </li>
                    </ul>
                </div>
            </div>

            <div class="lg:w-2/3">

                <div class="flex flex-wrap gap-2 mb-6">
                    <button onclick="pilihKategori('Pengajuan Survei', this)" class="tab-btn active bg-emerald-600 text-white px-5 py-3 rounded-xl text-sm font-bold shadow-lg shadow-emerald-200 transition-all">
                        1. Pengajuan Survei
                    </button>
                    <button onclick="pilihKategori('Izin Penelitian', this)" class="tab-btn bg-white text-slate-500 border border-slate-200 hover:bg-slate-50 px-5 py-3 rounded-xl text-sm font-bold transition-all">
                        2. Izin Penelitian
                    </button>
                    <button onclick="pilihKategori('KEPK', this)" class="tab-btn bg-white text-slate-500 border border-slate-200 hover:bg-slate-50 px-5 py-3 rounded-xl text-sm font-bold transition-all">
                        3. KEPK
                    </button>
                    <button onclick="window.location.href='#riwayat'" class="bg-slate-800 text-white hover:bg-slate-900 px-5 py-3 rounded-xl text-sm font-bold transition-all ml-auto">
                        Lihat Riwayat Saya
                    </button>
                </div>

                <div class="bg-white p-8 md:p-10 rounded-[2.5rem] shadow-sm border border-slate-100">
                    <div class="flex items-center gap-3 mb-8 pb-6 border-b border-slate-100">
                        <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-black text-slate-800 text-lg">Formulir <span id="judul-kategori" class="text-emerald-600">Pengajuan Survei</span></h3>
                            <p class="text-xs text-slate-500 mt-1">Lengkapi data di bawah ini dan unggah dokumen pendukung.</p>
                        </div>
                    </div>

                    <form action="{{ route('user.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        <input type="hidden" name="jenis_pengajuan" id="input_jenis_pengajuan" value="Pengajuan Survei">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-700">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-emerald-500 focus:border-emerald-500" placeholder="Sesuai KTP">
                            </div>

                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-700">NIK / NIP / NIM</label>
                                <input type="text" name="identitas" value="{{ auth()->user()->nip }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-emerald-500 focus:border-emerald-500" readonly>
                            </div>

                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-700">No Telepon / WhatsApp</label>
                                <input type="text" name="no_telp" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-emerald-500 focus:border-emerald-500" placeholder="08123456789">
                            </div>

                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-700">Email Aktif</label>
                                <input type="email" name="email" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-emerald-500 focus:border-emerald-500" placeholder="email@contoh.com">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-700">Asal Instansi / Universitas</label>
                            <input type="text" name="asal_instansi" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-emerald-500 focus:border-emerald-500" placeholder="Contoh: Universitas Brawijaya">
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-700">Judul Penelitian</label>
                            <textarea name="judul_penelitian" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-emerald-500 focus:border-emerald-500" placeholder="Masukkan judul lengkap penelitian Anda..."></textarea>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-700">Upload Dokumen Permohonan (PDF/DOC)</label>
                            <div class="border-2 border-dashed border-slate-300 rounded-xl p-6 bg-slate-50 text-center hover:bg-slate-100 transition cursor-pointer">
                                <input type="file" name="file_dokumen" class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-700 hover:file:bg-emerald-200 cursor-pointer" required>
                            </div>
                            <p class="text-[10px] text-slate-500 mt-1">* Jadikan 1 file PDF jika terdapat banyak dokumen lampiran.</p>
                        </div>

                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-emerald-200 transition-all transform hover:-translate-y-1 uppercase tracking-widest mt-4">
                            Kirim Permohonan
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<div id="riwayat" class="bg-white p-8 md:p-10 rounded-[2.5rem] shadow-sm border border-slate-100 scroll-mt-10">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-12 h-12 bg-slate-900 text-white rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 class="font-black text-slate-800 text-xl uppercase tracking-tight">Riwayat Pengajuan Saya</h3>
                    <p class="text-xs text-slate-500 mt-1">Pantau status persetujuan dokumen Anda di sini.</p>
                </div>
            </div>

            <div class="w-full overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[700px]">
                    <thead>
                        <tr class="border-b-2 border-slate-100">
                            <th class="py-4 px-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Judul & Kategori</th>
                            <th class="py-4 px-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Waktu Kirim</th>
                            <th class="py-4 px-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status Terkini</th>
                            <th class="py-4 px-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Berkas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($submissions as $sub)
                        <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition">
                            <td class="py-5 px-4">
                                <p class="text-sm font-bold text-slate-800 line-clamp-1" title="{{ $sub->judul_penelitian }}">{{ $sub->judul_penelitian }}</p>
                                <p class="text-xs font-semibold text-slate-500 mt-1">{{ $sub->jenis_pengajuan }}</p>
                            </td>
                            <td class="py-5 px-4">
                                <span class="text-xs font-semibold text-slate-600">{{ $sub->created_at->format('d M Y, H:i') }}</span>
                            </td>
                            <td class="py-5 px-4">
                                @if($sub->status == 'pending')
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-700 border border-yellow-200 rounded text-[10px] font-black tracking-widest uppercase shadow-sm">Menunggu Admin</span>
                                @elseif($sub->status == 'diproses')
                                    <span class="px-3 py-1 bg-blue-100 text-blue-700 border border-blue-200 rounded text-[10px] font-black tracking-widest uppercase shadow-sm">Sedang Diproses</span>
                                @elseif($sub->status == 'selesai')
                                    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 border border-emerald-200 rounded text-[10px] font-black tracking-widest uppercase shadow-sm">Disetujui (ACC)</span>
                                @elseif($sub->status == 'ditolak')
                                    <span class="px-3 py-1 bg-red-100 text-red-700 border border-red-200 rounded text-[10px] font-black tracking-widest uppercase shadow-sm">Ditolak</span>
                                @endif
                            </td>
                            <td class="py-5 px-4 text-right">
                                <a href="{{ asset('storage/' . $sub->file_path) }}" target="_blank" class="text-[10px] font-bold text-slate-400 hover:text-blue-600 transition block mb-2">Lihat Berkas Saya</a>

                                @if($sub->status == 'selesai')
                                    @if(isset($surats[$sub->jenis_pengajuan]) && $surats[$sub->jenis_pengajuan]->count() > 0)
                                        <div class="flex flex-col gap-2 mt-2">
                                            <span class="text-[9px] font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded inline-block text-center mb-1">
                                                ✓ Selamat! Izin Anda Disetujui
                                            </span>

                                            @foreach($surats[$sub->jenis_pengajuan] as $index => $surat)
                                                <a href="{{ asset('storage/' . $surat->file_path) }}" target="_blank" class="inline-flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-2 rounded-lg text-[10px] font-black tracking-widest uppercase transition shadow-sm">
                                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                                    Unduh Berkas {{ $index + 1 }}
                                                </a>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-[9px] font-bold text-red-400 italic bg-red-50 px-2 py-1 rounded block mt-2 text-center">
                                            Admin belum mengunggah format surat untuk kategori ini.
                                        </span>
                                    @endif
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center">
                                <div class="text-slate-300 text-4xl mb-3">📝</div>
                                <p class="text-sm font-bold text-slate-500">Anda belum pernah melakukan pengajuan.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        </div>
</div>

<script>
    function pilihKategori(kategori, elemen) {
        document.getElementById('judul-kategori').innerText = kategori;
        document.getElementById('input_jenis_pengajuan').value = kategori;

        let tabs = document.querySelectorAll('.tab-btn');
        tabs.forEach(tab => {
            tab.classList.remove('bg-emerald-600', 'text-white', 'shadow-lg', 'shadow-emerald-200');
            tab.classList.add('bg-white', 'text-slate-500', 'border', 'border-slate-200');
        });

        elemen.classList.remove('bg-white', 'text-slate-500', 'border', 'border-slate-200');
        elemen.classList.add('bg-emerald-600', 'text-white', 'shadow-lg', 'shadow-emerald-200');
    }
</script>
@endsection
