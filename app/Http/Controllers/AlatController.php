<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alat;

class AlatController extends Controller
{
    // 🔹 GET /api/alat
    public function index()
    {
        return response()->json(Alat::all(), 200);
    }

    // 🔹 POST /api/alat
    public function store(Request $request)
    {
        $request->validate([
            'nama_alat'   => 'required',
            'merk'        => 'required',
            'nomor_seri'  => 'required',
            'tahun'       => 'required|integer'
        ]);

        $alat = Alat::create($request->all());

        return response()->json([
            'message' => 'Data berhasil ditambahkan',
            'data' => $alat
        ], 201);
    }

    // 🔹 PUT /api/alat/{id}
    public function update(Request $request, $id)
    {
        $alat = Alat::find($id);

        if (!$alat) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $alat->update([
            'nama_alat'   => $request->nama_alat,
            'merk'        => $request->merk,
            'nomor_seri'  => $request->nomor_seri,
            'tahun'       => $request->tahun
        ]);

        return response()->json([
            'message' => 'Data berhasil diupdate',
            'data' => $alat
        ], 200);
    }

    // 🔹 DELETE /api/alat/{id}
    public function destroy($id)
    {
        $alat = Alat::find($id);

        if (!$alat) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $alat->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ], 200);
    }
}

