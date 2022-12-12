<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;
    protected $table = "guru";
    protected $primaryKey = "id";
    protected $fillable = [
        'id',
        'nama_guru',
        'nip',
        'mata_pelajaran',
        'alamat',
    ];

    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }

    public function kelas()
    {
        return $this->hasOne(KelasJurusan::class);
    }  
}
