<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Laporan;
use App\Models\Pelanggaran;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $laporan = Laporan::with(['siswa','pelanggaran'])->get();
        return view('dashboard.laporan.laporan',compact(['laporan']));
    }

    public function create()
    {
        $nmsiswa = Siswa::all();
        $btkpelanggaran = Pelanggaran::all();
        return view('dashboard.laporan.tambah_laporan',compact(['nmsiswa','btkpelanggaran']));
    }

    public function store(Request $request)
    {
        $data = new Laporan;
        $data-> siswa_id = $request -> siswa_id;
        $data-> pelanggaran_id = $request -> pelanggaran_id;

        $data->save();

        return redirect('/laporan'); 
    }

    public function edit($id)
    {
        $nmsiswa = Siswa::all();
        $btkpelanggaran = Pelanggaran::all();
        $laporan = Laporan::with(['siswa','pelanggaran'])->find($id);
        return view('dashboard.laporan.edit_laporan', compact(['laporan','nmsiswa','btkpelanggaran']));
    }

    public function update(Request $request, $id)
    {
        $laporan = Laporan::find($id);

        $data = [
            'siswa_id' => $request['siswa_id'],
            'jenis_pelanggaran' => $request['jenis_pelanggaran'],
        ];

        $laporan->update($data);
        return redirect('/laporan');
    }

    public function destroy($id)
    {
        $hapus = Laporan::findorfail($id);

        $hapus->delete();

        return redirect('/laporan');
    }
}
