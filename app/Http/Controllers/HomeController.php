<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Hiu;
use App\Models\Registrasi;
use App\Models\tiket;
use Carbon\Carbon;
class HomeController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');
        $data = Hiu::whereMonth('tanggal', $bulan)
        ->whereYear('tanggal', $tahun)
        ->pluck('jumlah', 'tanggal', 'bulan', 'tahun');
        $start = Carbon::create($tahun, $bulan, 1);
        $end = $start->copy()->endOfMonth();
        $tanggalList = [];
        while ($start->lte($end)) {
            $tgl = $start->format('Y-m-d'); 
            $tanggalList[$tgl] = $data[$tgl] ?? 0; 
            $start->addDay();
        }
        $tiket = tiket::all();
        $registrasi = Registrasi::first();
        $events = Event::latest()->get();
        return view('public.home', compact('events', 'data', 'bulan', 'tahun', 'registrasi', 'tanggalList', 'tiket'));
    }
}