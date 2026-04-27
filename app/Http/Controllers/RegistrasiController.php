<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registrasi;
use App\Models\Tiket;
use Carbon\Carbon;
class RegistrasiController extends Controller
{
    public function index($pangkalan)    
    {
        if (!session('qr_login') || session('pangkalan') != $pangkalan) {
            abort(403, 'Harus scan QR dulu!');
        }
        
        $data = Registrasi::with(['tiket'])->get();
        $tikets = Tiket::where('pangkalan', $pangkalan)->get();
        return view('public.registrasi', compact('pangkalan', 'data', 'tikets'));
    }

    public function store(Request $request)
    {   
        if (!session('qr_login')) {
            return redirect('/')->with('error', 'Scan QR dulu!');
        }

        // optional: expired
        if (now()->diffInMinutes(session('waktu_masuk')) > 2) {
            session()->flush();
            return redirect('/')->with('error', 'QR expired!');
        }

        $pangkalan = $request->pangkalan ?? 0;
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'anak' => 'required|integer',
            'dewasa' => 'required|integer',
            'no_hp' => 'required',
            'pangkalan' => 'required'
        ]);
        
        $tikets = Tiket::find($request->tiket_id);
        $total = ($request->anak * $tikets->h_peranak) + ($request->dewasa * $tikets->h_dewasa);
        $jumlah_pengunjung = $request->anak + $request->dewasa;
        Registrasi::create([
            'nama' => $request->nama,
            'tiket_id' => $request->tiket_id,
            'alamat' => $request->alamat,
            'anak' => $request->anak,
            'dewasa' => $request->dewasa,
            'jumlah_pengunjung' => $jumlah_pengunjung,
            'total' => $total,
            'no_hp' => $request->no_hp,
            'pangkalan' => $request->pangkalan,
        ]);

        return back()->with('success', 'Registrasi berhasil!');
    }           
    public function tiket()
    {
        return $this->belongsTo(\App\Models\Tiket::class, 'tiket_id');
    }
    public function loginQR($pangkalan, $token)
    {
        $validTokens = [
            '3' => '9fA3kLx8QzP7',
            '4' => 'X2mN9vR4TqW1',
        ];

        if (!isset($validTokens[$pangkalan]) || $validTokens[$pangkalan] !== $token) {
            abort(403, 'Akses hanya lewat QR');
        }

        session([
            'qr_login' => true,
            'pangkalan' => $pangkalan,
            'waktu_masuk' => now()
        ]);

        return redirect("/registrasi/$pangkalan");
    }

}
