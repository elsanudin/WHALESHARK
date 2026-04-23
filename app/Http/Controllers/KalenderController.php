<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KalenderController extends Controller
{
    $data = Hiu::pluck('jumlah', 'tanggal');

    return view('public.kalender', compact('data'));
}
