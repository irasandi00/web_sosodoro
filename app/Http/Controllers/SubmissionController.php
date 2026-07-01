<?php

namespace App\Http\Controllers;

use App\Models\ResearchSubmission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'jenis_pengajuan'  => 'required|string',
            'nama_lengkap'     => 'required|string|max:255',
            'identitas'        => 'required|string|max:255',
            'no_telp'          => 'required|string|max:20',
            'email'            => 'required|email|max:255',
            'asal_instansi'    => 'required|string|max:255',
            'judul_penelitian' => 'required|string',
            'file_dokumen'     => 'required|mimes:pdf,doc,docx|max:5120', // Maks 5MB
        ]);

        // AMBIL DATA USER SECARA EKSPLISIT (Cara paling aman agar VS Code tidak error)
        $user = User::find(Auth::id());
        $filePath = null;

        // 2. Proses Upload File
        if ($request->hasFile('file_dokumen')) {
            $file = $request->file('file_dokumen');

            // Format nama file: NIP_JenisPengajuan_Waktu.ekstensi
            $filename = $user->nip . '_' . str_replace(' ', '', $request->jenis_pengajuan) . '_' . time() . '.' . $file->getClientOriginalExtension();

            // Simpan di folder storage/app/public/dokumen_pengajuan
            $filePath = $file->storeAs('dokumen_pengajuan', $filename, 'public');
        }

        // 3. Simpan ke Database
        ResearchSubmission::create([
            'user_id'          => $user->id,
            'jenis_pengajuan'  => $request->jenis_pengajuan,
            'nama_lengkap'     => $request->nama_lengkap,
            'identitas'        => $request->identitas,
            'no_telp'          => $request->no_telp,
            'email'            => $request->email,
            'asal_instansi'    => $request->asal_instansi,
            'judul_penelitian' => $request->judul_penelitian,
            'file_path'        => $filePath,
            'status'           => 'pending',
        ]);

        // 4. Kembali ke Dashboard User dengan pesan sukses
        return back()->with('success', 'Pengajuan berhasil dikirim! Silakan tunggu konfirmasi dari Admin.');
    }
}
