<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\KelasJurusan;
use Illuminate\Http\Request;

class KelasJurusanController extends Controller
{

    public function index()
    {
        $kelas = KelasJurusan::with('guru')->get();
        return view('dashboard.kelas.kelas_jurusan', compact(['kelas']));
    }

    public function create()
    {
        $wali_kelas = Guru::all();
        return view('dashboard.kelas.tambah_kelas',compact(['wali_kelas']));
    }

    public function store(Request $request)
    {
        $data = new KelasJurusan;
        $data-> kelas_jurusan = $request -> kelas_jurusan;
        $data-> guru_id = $request -> guru_id;

        $data->save();

        return redirect('/kelas_jurusan');
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        $hapus = KelasJurusan::findorfail($id);

        $hapus->delete();

        return redirect('/laporan');
    }
}
