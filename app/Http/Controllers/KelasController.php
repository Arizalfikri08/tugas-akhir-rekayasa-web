<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    public function create(Request $request)
    {
        return Kelas::create($request->all());
    }

    public function read()
    {
        return Kelas::all();
    }

    public function update(Request $request)
    {
        $kelas = Kelas::find($request->id);
        $kelas->update($request->all());
        return $kelas;
    }

    public function delete(Request $request)
    {
        Kelas::destroy($request->id);
        return response()->json(['message'=>'Data kelas dihapus']);
    }
}
