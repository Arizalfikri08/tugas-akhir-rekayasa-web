<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;

class GuruController extends Controller
{
    public function create(Request $request)
    {
        return Guru::create($request->all());
    }

    public function read()
    {
        return Guru::all();
    }

    public function update(Request $request)
    {
        $guru = Guru::find($request->id);
        $guru->update($request->all());
        return $guru;
    }

    public function delete(Request $request)
    {
        Guru::destroy($request->id);
        return response()->json(['message'=>'Data guru dihapus']);
    }
}
