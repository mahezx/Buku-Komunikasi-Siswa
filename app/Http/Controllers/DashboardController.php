<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Laporan;
use App\Models\Pelanggaran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $hitungsiswa = Siswa::count();
        $hitungguru = Guru::count();
        $hitungpel = Laporan::count();
        $dashboard = Laporan::with(['siswa','pelanggaran'])->get();
        return view('dashboard.beranda.index',compact('dashboard','hitungsiswa','hitungguru','hitungpel'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Dashboard $dashboard)
    {
        //
    }

    public function edit(Dashboard $dashboard)
    {
        //
    }

    public function update(Request $request, Dashboard $dashboard)
    {
        //
    }

    public function destroy(Dashboard $dashboard)
    {
        //
    }
}
