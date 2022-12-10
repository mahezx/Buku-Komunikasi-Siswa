<?php

namespace App\Http\Controllers;

use App\Models\Pelanggaran;
use Illuminate\Http\Request;

class PelanggaranController extends Controller
{

    public function index()
    {
        $pelanggaran = Pelanggaran::with('siswa')->get();
        return view('dashboard.pelanggaran.pelanggaran', compact(['pelanggaran']));
    }

    public function create()
    {
        return view('dashboard.pelanggaran.tambah_pelanggaran');
    }

    public function store(Request $request)
    {
        $data = new Pelanggaran;
        $data-> bentuk_pelanggaran = $request -> bentuk_pelanggaran;
        $data-> jenis_pelanggaran = $request -> jenis_pelanggaran;
        $data->sanksi = $request -> sanksi;
        $data->poin = $request -> poin;

        $data->save();

        return redirect('/data_pelanggaran');
    }

    public function edit($id)
    {
        $pelanggaran = Pelanggaran::find($id);
        return view('dashboard.pelanggaran.edit_pelanggaran', compact(['pelanggaran']));
    }

    public function update(Request $request, $id)
    {
        $pelanggaran = Pelanggaran::find($id);

        $data = [
            'bentuk_pelanggaran' => $request['bentuk_pelanggaran'],
            'jenis_pelanggaran' => $request['jenis_pelanggaran'],
            'sanksi' => $request['sanksi'],
            'poin' => $request['poin'],
        ];

        $pelanggaran->update($data);
        return redirect('/data_pelanggaran');
    }

    public function destroy($id)
    {
        $hapus = Pelanggaran::findorfail($id);

        $hapus->delete();

        return redirect('/data_pelanggaran');
    }
}
