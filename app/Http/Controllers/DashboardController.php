<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Chart 1: Pegawai per gender
        $genderData = Pegawai::select(
                'gender',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('gender')
            ->get();

        // Chart 2: Pegawai per pekerjaan
        $pekerjaanData = Pegawai::select(
                'pekerjaan.nama',
                DB::raw('COUNT(*) as total') 
            )
            ->join('pekerjaan', 'pegawai.pekerjaan_id', '=', 'pekerjaan.id')
            ->groupBy('pekerjaan.nama')
            ->get();

        return view('home', compact('genderData', 'pekerjaanData'));
    }
}
