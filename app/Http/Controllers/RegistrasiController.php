<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registrasi;

class RegistrasiController extends Controller
{
    public function index($pangkalan)
    {
        return view('public.registrasi', compact('pangkalan'));
    }

    public function store(Request $request)
    {   
        $pangkalan = $request->pangkalan ?? 0;
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'anak' => 'required|integer',
            'dewasa' => 'required|integer',
            'no_hp' => 'required',
            'pangkalan' => 'required'
        ]);

        $total = $request->anak + $request->dewasa;
        Registrasi::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'anak' => $request->anak,
            'dewasa' => $request->dewasa,
            'total' => $total,
            'no_hp' => $request->no_hp,
            'pangkalan' => $request->pangkalan,
        ]);

        return back()->with('success', 'Registrasi berhasil!');
    }           
}
