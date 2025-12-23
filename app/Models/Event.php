<?php

// app/Models/Event.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events'; // Sesuaikan nama tabel kamu

    // TAMBAHKAN 'kuota' DISINI 👇
    protected $fillable = [
        'nama_event',    // sesuaikan dengan database (snake_case)
        'kategori',
        'tanggal_event',
        'lokasi',
        'deskripsi',
        'image',
        'harga',
        'kuota',         // <--- WAJIB HURUF KECIL (sesuai gambar DB)
        'status_event'   // Jika ada
    ];
}