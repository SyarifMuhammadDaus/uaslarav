<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alat;

class AlatWebController extends Controller
{
    public function index()
    {
        $alat = Alat::all();
        return view('alat.index', compact('alat'));
    }

    public function create()
    {
        return view('alat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_alat'  => 'required',
            'merk'       => 'required',
            'nomor_seri' => 'required',
            'tahun'      => 'required|integer'
        ]);

        Alat::create($request->all());

        return redirect('/alat')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $alat = Alat::findOrFail($id);
        return view('alat.edit', compact('alat'));
    }

    public function update(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);
        $alat->update($request->all());

        return redirect('/alat')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Alat::destroy($id);
        return redirect('/alat')->with('success', 'Data berhasil dihapus');
    }
}
