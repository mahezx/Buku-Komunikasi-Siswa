<?php

namespace App\Http\Controllers;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Laporan;
use App\Models\Pelanggaran;
use Illuminate\Http\Request;

class SiswaController extends Controller
{

    public function index()
    {
        $siswa = Siswa::with(['guru','pelanggaran'])->get();

        return view('dashboard.siswa.siswa', compact(['siswa']));
    }

    public function create()
    {
        $wali_kelas = Guru::all();
        return view('dashboard.siswa.tambah_siswa', compact(['wali_kelas']));
    }

    public function store(Request $request)
    {
        $this -> validate($request, 
            [
                'image' => 'mimes:jpeg,jpg,png',
            ]
        );
        if($request->hasfile('gambar')){
            $nm = $request->gambar;
            $namaFile = $nm->getClientOriginalName();
            $nm->move(public_path().'/assets/images/profile-picture/gambar_siswa/', $namaFile);

            $data = new Siswa;
            $data->nama_siswa = $request -> nama_siswa;
            $data->gambar = $namaFile;
            $data->jenis_kelamin = $request -> jenis_kelamin;
            $data->jurusan = $request -> jurusan;
            $data->nisn = $request -> nisn;
            $data->guru_id = $request -> guru_id;
            $data->no_telp = $request -> no_telp;
            $data->email = $request -> email;
            $data->password = $request -> password;
            $data->alamat = $request -> alamat;
        }
        else
        {
            $data = new Siswa;
            $data->nama_siswa = $request -> nama_siswa;
            // $data->gambar = $gambarDefault;
            $data->jenis_kelamin = $request -> jenis_kelamin;
            $data->jurusan = $request -> jurusan;
            $data->nisn = $request -> nisn;
            $data->guru_id = $request -> guru_id;
            $data->no_telp = $request -> no_telp;
            $data->email = $request -> email;
            $data->password = $request -> password;
            $data->alamat = $request -> alamat;
        }

            $data->save();

            return redirect('/siswa');
    }

    public function edit($id)
    {
        $siswa = Siswa::find($id);
        return view('dashboard.siswa.edit_siswa', compact(['siswa']));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::find($id);
        $gambarAwal = $siswa->gambar;

        $data = [
            'nama_siswa' => $request['nama_siswa'],
            'gambar' => $gambarAwal,
            'jenis_kelamin' => $request['jenis_kelamin'],
            'jurusan' => $request['jurusan'],
            'nisn' => $request['nisn'],
            'kelas' => $request['kelas'],
            'email' => $request['email'],
            'password' => $request['password'],
            'alamat' => $request['alamat'],
            'poin' => $request['poin'],
        ];

        if($request->hasfile('gambar')){
        $request->gambar->move(public_path().'/assets/images/profile-picture/gambar_siswa/', $gambarAwal);
        }

        $siswa->update($data);
        return redirect('/siswa');

    }

    public function destroy($id)
    {
        $hapus = Siswa::findorfail($id);

        $file = public_path('/assets/images/profile-picture/gambar_siswa/').$hapus->gambar;
        if (file_exists($file)){
            @unlink($file);
        }

        $hapus->delete();

        return redirect('/siswa');
    }
}