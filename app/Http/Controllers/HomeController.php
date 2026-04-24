<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Hiu;
use App\Models\Registrasi;
class HomeController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');
        $data = Hiu::whereMonth('tanggal', $bulan)
        ->whereYear('tanggal', $tahun)
        ->pluck('jumlah', 'tanggal', 'bulan', 'tahun');
        $registrasi = Registrasi::first();
        $events = Event::latest()->get();
        return view('public.home', compact('events', 'data', 'bulan', 'tahun', 'registrasi'));
    }
}