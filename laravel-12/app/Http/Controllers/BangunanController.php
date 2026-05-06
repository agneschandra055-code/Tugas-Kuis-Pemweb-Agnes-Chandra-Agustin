<?php

namespace App\Http\Controllers;

use App\Models\Bangunan;
use Illuminate\Http\Request;

class BangunanController extends Controller
{
    public function index()
    {

        $bangunan = Bangunan::all();

        return view('bangunan.bangunan', compact('bangunan'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'alamat' => 'required',
            'luas_kamar' => 'required',
            'jenis_kamar' => 'required',
            'is_full' => 'required',
            'harga' => 'required',
        ]);

        Bangunan::create([
            'alamat' => $request->alamat,
            'luas_kamar' => $request->luas_kamar,
            'jenis_kamar' => $request->jenis_kamar,
            'is_full' => $request->is_full,
            'harga' => $request->harga,
        ]);

        return redirect('/bangunan');
    }

    public function pageUpdate($id)
    {

        $bangunan = Bangunan::find($id);

        return view('bangunan.updateBangunan', compact('bangunan'));
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'alamat' => 'required',
            'luas_kamar' => 'required',
            'jenis_kamar' => 'required',
            'is_full' => 'required',
            'harga' => 'required',
        ]);

        $bangunan = Bangunan::find($id);

        $bangunan->update([
            'alamat' => $request->alamat,
            'luas_kamar' => $request->luas_kamar,
            'jenis_kamar' => $request->jenis_kamar,
            'is_full' => $request->is_full,
            'harga' => $request->harga,
        ]);

        return redirect('/bangunan');
    }

    public function destroy($id)
    {
        $bangunan = Bangunan::find($id);
        $bangunan->delete();

        return redirect('/bangunan');
    }
}
