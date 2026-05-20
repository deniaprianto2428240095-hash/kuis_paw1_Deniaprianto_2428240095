<?php

namespace App\Http\Controllers;

use App\Models\Fakultas;
use Illuminate\Http\Request;

class FakultasController extends Controller
{
    public function index()
    {
        $data = Fakultas::all();

        return view('fakultas.index', compact('data'));
    }

    public function create()
    {
        return view('fakultas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_fakultas' => 'required',
            'nama_dekan' => 'required'
        ]);

        Fakultas::create([
            'nama_fakultas' => $request->nama_fakultas,
            'nama_dekan' => $request->nama_dekan
        ]);

        return redirect('/fakultas')
            ->with('success', 'Data berhasil disimpan');
    }

    public function edit($id)
    {
        $data = Fakultas::findOrFail($id);

        return view('fakultas.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Fakultas::findOrFail($id);

        $data->update([
            'nama_fakultas' => $request->nama_fakultas,
            'nama_dekan' => $request->nama_dekan
        ]);

        return redirect('/fakultas')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $data = Fakultas::findOrFail($id);

        $data->delete();

        return redirect('/fakultas')
            ->with('success', 'Data berhasil dihapus');
    }
}