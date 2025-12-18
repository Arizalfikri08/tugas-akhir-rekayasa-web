<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    public function store(Request $request)
    {
        // pastikan token kebaca
        if (!$request->user()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // validasi
        $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:siswa',
            'alamat' => 'required'
        ]);

        $siswa = Siswa::create([
            'nama' => $request->nama,
            'nis' => $request->nis,
            'alamat' => $request->alamat
        ]);

        return response()->json([
            'message' => 'Siswa berhasil ditambahkan',
            'data' => $siswa
        ], 201);
    }

    public function read()
    {
        return response()->json(Siswa::all());
    }
}
