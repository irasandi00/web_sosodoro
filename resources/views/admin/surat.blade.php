<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Surat Resmi - DIKLIT SOSODORO</title>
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
            <a href="{{ route('admin.dokumen') }}" class="flex items-center gap-3 text-slate-400 hover:text-white hover:bg-slate-800 px-4 py-3.5 rounded-xl font-semibold text-sm transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Kelola Dokumen
            </a>
            <a href="{{ route('admin.surat') }}" class="flex items-center gap-3 bg-emerald-500 text-white px-4 py-3.5 rounded-xl font-bold text-sm transition shadow-lg shadow-emerald-500/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"></path></svg>
                File Surat Resmi
            </a>
        </nav>

        <div class="p-6">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-3 text-red-400 hover:text-red-300 font-bold text-sm transition">
                    <div class="w-2 h-6 bg-red-500 rounded-full"></div> Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-y-auto relative z-10">
        <header class="h-24 px-10 flex items-center justify-between flex-shrink-0">
            <h2 class="text-xl font-bold text-slate-900">Pusat Data Dokumen Master</h2>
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

            <p class="text-slate-500 text-sm mb-6 max-w-3xl leading-relaxed">
                Manajemen File Surat Resmi & Template. Anda dapat mengunggah <strong>lebih dari satu file</strong> per kategori. Seluruh file yang ada di dalam kotak ini akan otomatis dikirim ke Mahasiswa ketika pengajuannya Anda setujui (ACC).
            </p>

            @php
                $kategoriList = ['Pengajuan Survei', 'Izin Penelitian', 'KEPK'];
            @endphp

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                @foreach($kategoriList as $kat)
                @php
                    // Hitung jumlah file yang ada di kategori ini
                    $fileCount = isset($surats[$kat]) ? $surats[$kat]->count() : 0;
                @endphp
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col h-full">

                    <div class="flex justify-between items-start mb-6 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="font-black text-slate-800 text-lg uppercase tracking-tight">{{ $kat }}</h3>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">
                                @if($fileCount > 0)
                                    <span class="text-emerald-500">{{ $fileCount }} File Tersedia</span>
                                @else
                                    <span class="text-red-400">Belum Ada File</span>
                                @endif
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-slate-50 text-slate-400 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"></path></svg>
                        </div>
                    </div>

                    <div class="flex-1 mb-6">
                        @if($fileCount > 0)
                            <div class="space-y-3">
                                @foreach($surats[$kat] as $index => $surat)
                                <div class="flex items-center justify-between bg-slate-50 p-3 rounded-xl border border-slate-100 hover:border-blue-200 transition group">
                                    <a href="{{ asset('storage/' . $surat->file_path) }}" target="_blank" class="flex items-center gap-3 overflow-hidden">
                                        <div class="bg-blue-100 text-blue-600 p-2 rounded-lg shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                        </div>
                                        <div class="truncate">
                                            <p class="text-xs font-bold text-slate-700 truncate group-hover:text-blue-600">Dokumen {{ $index + 1 }}</p>
                                            <p class="text-[9px] text-slate-400 font-medium truncate">{{ basename($surat->file_path) }}</p>
                                        </div>
                                    </a>

                                    <form action="{{ route('admin.surat.hapus', $surat->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus file ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-slate-300 hover:text-red-500 bg-white hover:bg-red-50 p-2 rounded-lg transition shadow-sm border border-slate-100">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="h-24 flex flex-col items-center justify-center text-center border-2 border-dashed border-slate-200 rounded-xl bg-slate-50">
                                <span class="text-xl mb-1">📭</span>
                                <p class="text-xs font-bold text-slate-400">Belum ada file</p>
                            </div>
                        @endif
                    </div>

                    <form action="{{ route('admin.surat.upload') }}" method="POST" enctype="multipart/form-data" class="mt-auto border-t border-slate-100 pt-6">
                        @csrf
                        <input type="hidden" name="kategori" value="{{ $kat }}">

                        <label class="flex flex-col items-center justify-center w-full h-28 border-2 border-slate-300 border-dashed rounded-xl cursor-pointer bg-slate-50 hover:bg-emerald-50 hover:border-emerald-300 transition group relative overflow-hidden">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center px-4">
                                <svg class="w-6 h-6 mb-2 text-slate-400 group-hover:text-emerald-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                <p class="mb-1 text-[11px] text-slate-500 font-bold"><span class="text-emerald-600">Klik & Pilih File</span></p>
                                <p class="text-[9px] text-slate-400 uppercase tracking-widest">Bisa pilih > 1 file sekaligus</p>
                            </div>
                            <input type="file" name="file_surat[]" multiple required class="hidden file-input" onchange="updateFileName(this, 'filename-{{ Str::slug($kat) }}')" />
                        </label>

                        <p id="filename-{{ Str::slug($kat) }}" class="text-[10px] text-emerald-600 font-bold mt-2 text-center h-4"></p>

                        <button type="submit" class="w-full mt-2 bg-slate-900 hover:bg-slate-800 text-white py-3.5 rounded-xl text-xs font-bold transition uppercase tracking-widest shadow-lg shadow-slate-200 flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            Upload File
                        </button>
                    </form>
                </div>
                @endforeach
            </div>

        </div>
    </main>

    <script>
        function updateFileName(input, textId) {
            const textElement = document.getElementById(textId);
            if (input.files && input.files.length > 1) {
                textElement.innerText = "✓ " + input.files.length + " file dipilih. Siap diupload!";
            } else if (input.files && input.files.length === 1) {
                textElement.innerText = "✓ 1 file dipilih: " + input.files[0].name;
            } else {
                textElement.innerText = "";
            }
        }
    </script>
</body>
</html>
