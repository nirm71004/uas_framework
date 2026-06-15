<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    public function index()
    {
        $mobils = Mobil::latest()->get();
        return view('mobil.index', compact('mobils'));
    }

    public function create()
    {
        return view('mobil.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_plat' => 'required|unique:mobils',
            'merk' => 'required',
            'model' => 'required',
            'tahun' => 'required|integer',
            'warna' => 'required',
            'harga_sewa_per_hari' => 'required|numeric',
        ]);

        Mobil::create($request->all());
        return redirect()->route('mobil.index')->with('success', 'Data mobil berhasil ditambahkan!');
    }

    public function show(Mobil $mobil)
    {
        return view('mobil.show', compact('mobil'));
    }

    public function edit(Mobil $mobil)
    {
        return view('mobil.edit', compact('mobil'));
    }

    public function update(Request $request, Mobil $mobil)
    {
        $request->validate([
            'no_plat' => 'required|unique:mobils,no_plat,' . $mobil->id,
            'merk' => 'required',
            'model' => 'required',
            'tahun' => 'required|integer',
            'warna' => 'required',
            'harga_sewa_per_hari' => 'required|numeric',
        ]);

        $mobil->update($request->all());
        return redirect()->route('mobil.index')->with('success', 'Data mobil berhasil diupdate!');
    }

    public function destroy(Mobil $mobil)
    {
        $mobil->delete();
        return redirect()->route('mobil.index')->with('success', 'Data mobil berhasil dihapus!');
    }
}
