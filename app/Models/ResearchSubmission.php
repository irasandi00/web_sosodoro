<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchSubmission extends Model
{
    protected $fillable = [
        'user_id', 'jenis_pengajuan', 'nama_lengkap', 'identitas',
        'no_telp', 'email', 'asal_instansi', 'judul_penelitian',
        'file_path', 'status'
    ];

    // Relasi balik ke User
    public function user() {
        return $this->belongsTo(User::class);
    }
}
