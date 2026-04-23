<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Hiu;
class HomeController extends Controller
{
    public function index()
    {
        $data = Hiu::pluck('jumlah', 'tanggal');
        $events = Event::latest()->get();
        return view('public.home', compact('events', 'data'));
    }
}