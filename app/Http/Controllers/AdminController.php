<?php

namespace App\Http\Controllers;

use App\Models\SuratResmi;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard() {
        // Ambil data user yang belum di-ACC
        $pendingUsers = User::where('role', 'user')->where('is_active', false)->get();

        // Ambil data user yang SUDAH di-ACC (Sudah Aktif)
        $activeUsers = User::where('role', 'user')->where('is_active', true)->get();

        return view('admin.dashboard', compact('pendingUsers', 'activeUsers'));
    }

    public function approve($id) {
        $user = User::findOrFail($id);
        $user->update(['is_active' => true]);

        return back()->with('success', 'Akun ' . $user->username . ' berhasil disetujui.');
    }

    public function dokumen() {
        // Ambil semua data pengajuan beserta data usernya, urutkan dari yang terbaru
        $submissions = \App\Models\ResearchSubmission::with('user')->latest()->get();
        return view('admin.dokumen', compact('submissions'));
    }

    // Fungsi untuk memperbarui status dokumen pengajuan
    public function updateStatus(Request $request, $id) {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai,ditolak'
        ]);

        $submission = \App\Models\ResearchSubmission::findOrFail($id);
        $submission->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status dokumen untuk ' . $submission->nama_lengkap . ' berhasil diperbarui!');
    }

    // Menampilkan halaman upload surat resmi
    public function surat() {
        // UBAH: Gunakan groupBy agar bisa menampung banyak file per kategori
        $surats = SuratResmi::all()->groupBy('kategori');
        return view('admin.surat', compact('surats'));
    }

    // Memproses file surat yang diupload admin (Mendukung Multiple Files)
    public function uploadSurat(Request $request) {
        $request->validate([
            'kategori' => 'required|string',
            'file_surat' => 'required',
            'file_surat.*' => 'mimes:pdf,doc,docx|max:5120' // Validasi untuk setiap file
        ]);

        if($request->hasFile('file_surat')) {
            foreach($request->file('file_surat') as $file) {
                // Format nama: SURAT_Kategori_WaktuAcak.ekstensi
                $filename = 'SURAT_' . str_replace(' ', '', $request->kategori) . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                // Simpan ke storage
                $filePath = $file->storeAs('surat_resmi', $filename, 'public');

                // Gunakan CREATE (bukan updateOrCreate) agar file bertambah, bukan menimpa
                SuratResmi::create([
                    'kategori' => $request->kategori,
                    'file_path' => $filePath
                ]);
            }
        }

        return back()->with('success', 'File Surat untuk ' . $request->kategori . ' berhasil ditambahkan!');
    }

    // FUNGSI BARU: Menghapus file surat
    public function hapusSurat($id) {
        $surat = SuratResmi::findOrFail($id);

        // Hapus file fisik dari folder storage
        if(\Illuminate\Support\Facades\Storage::disk('public')->exists($surat->file_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($surat->file_path);
        }

        // Hapus data dari database
        $surat->delete();

        return back()->with('success', 'File berhasil dihapus dari sistem!');
    }
}
