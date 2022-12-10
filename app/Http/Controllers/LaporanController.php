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
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
