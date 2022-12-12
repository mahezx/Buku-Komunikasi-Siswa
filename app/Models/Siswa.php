<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Siswa extends Model
{
    use HasFactory;
    protected $table = "siswa";
    protected $primaryKey = "id";
    protected $fillable = [
        'id',
        'gambar',
        'nama_siswa',
        'kelas',
        'jurusan',
        'jenis_kelamin',
        'alamat',
        'no_telp',
        'email',
        'password',
        'guru_id',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function kelas()
    {
        return $this->belongsTo(KelasJurusan::class);
    }

    public function pelanggaran()
    {
        return $this->belongsToMany(Pelanggaran::class, 'pelanggaran_siswa');
    }
}
