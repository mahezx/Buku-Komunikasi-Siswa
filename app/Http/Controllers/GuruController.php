<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index()
    {
        $guru = Guru::all();
        return view('dashboard.guru.guru', compact(['guru']));
    }

    public function create()
    {
        return view('dashboard.guru.tambah_guru');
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
            $nm->move(public_path().'/assets/images/profile-picture/gambar_guru/', $namaFile);

            $data = new Guru;
            $data->nama_guru = $request -> nama_guru;
            $data->gambar = $namaFile;
            $data->nip = $request -> nip;
            $data->mata_pelajaran = $request -> mata_pelajaran;
            $data->alamat = $request -> alamat;
        }
        else
        {
            $data = new Guru;
            $data->nama_guru = $request -> nama_guru;
            // $data->gambar = $namaFile;
            $data->nip = $request -> nip;
            $data->mata_pelajaran = $request -> mata_pelajaran;
            $data->alamat = $request -> alamat;
        }

            $data->save();

            return redirect('/guru');
    }

    public function edit($id)
    {
        $guru = Guru::find($id);
        return view('dashboard.guru.edit_guru', compact(['guru']));
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::find($id);
        $gambarAwal = $guru->gambar;

        $data = [
            'nama_guru' => $request['nama_guru'],
            'gambar' => $gambarAwal,
            'nip' => $request['nip'],
            'jenis_kelamin' => $request['jenis_kelamin'],
            'mata_pelajaran' => $request['mata_pelajaran'],
            'alamat' => $request['alamat'],
        ];

        if($request->hasfile('gambar')){
        $request->gambar->move(public_path().'/assets/images/profile-picture/gambar_guru/', $gambarAwal);
        }

        $guru->update($data);
        return redirect('/guru');
    }

    public function destroy($id)
    {
        $hapus = Guru::findorfail($id);

        $file = public_path('/assets/images/profile-picture/gambar_guru/').$hapus->gambar;
        if (file_exists($file)){
            @unlink($file);
        }

        $hapus->delete();

        return redirect('/guru');
    }
}
