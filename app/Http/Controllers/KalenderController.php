<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hiu;

class KalenderController extends Controller
{
    public function index(Request $request)
    {
    $bulan = $request->bulan ?? date('m');
    $tahun = $request->tahun ?? date('Y');
    $data = Hiu::whereMonth('tanggal', $bulan)
        ->whereYear('tanggal', $tahun)
        ->pluck('jumlah', 'tanggal', 'bulan', 'tahun');

    return view('public.kalender', compact('data', 'bulan', 'tahun'));
    }
}
