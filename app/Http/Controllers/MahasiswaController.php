<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    // ========== RAW SQL ==========

    public function indexRaw()
    {
        $mahasiswa = DB::select("SELECT * FROM mahasiswa");
        return view('raw.index', compact('mahasiswa'));
    }

    public function storeRaw(Request $request)
    {
        DB::insert(
            "INSERT INTO mahasiswa (nama, nim, jurusan, created_at, updated_at) VALUES (?, ?, ?, ?, ?)",
            [$request->nama, $request->nim, $request->jurusan, now(), now()]
        );
        return redirect('/raw');
    }

    public function editRaw($id)
    {
        $mahasiswa = DB::selectOne("SELECT * FROM mahasiswa WHERE id = ?", [$id]);
        return view('raw.edit', compact('mahasiswa'));
    }

    public function updateRaw(Request $request, $id)
    {
        DB::update(
            "UPDATE mahasiswa SET nama = ?, nim = ?, jurusan = ?, updated_at = ? WHERE id = ?",
            [$request->nama, $request->nim, $request->jurusan, now(), $id]
        );
        return redirect('/raw');
    }

    public function deleteRaw($id)
    {
        DB::delete("DELETE FROM mahasiswa WHERE id = ?", [$id]);
        return redirect('/raw');
    }

    // ========== QUERY BUILDER ==========

    public function indexQB()
    {
        $mahasiswa = DB::table('mahasiswa')->get();
        return view('qb.index', compact('mahasiswa'));
    }

    public function storeQB(Request $request)
    {
        DB::table('mahasiswa')->insert([
            'nama'       => $request->nama,
            'nim'        => $request->nim,
            'jurusan'    => $request->jurusan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return redirect('/qb');
    }

    public function editQB($id)
    {
        $mahasiswa = DB::table('mahasiswa')->where('id', $id)->first();
        return view('qb.edit', compact('mahasiswa'));
    }

    public function updateQB(Request $request, $id)
    {
        DB::table('mahasiswa')->where('id', $id)->update([
            'nama'       => $request->nama,
            'nim'        => $request->nim,
            'jurusan'    => $request->jurusan,
            'updated_at' => now(),
        ]);
        return redirect('/qb');
    }

    public function deleteQB($id)
    {
        DB::table('mahasiswa')->where('id', $id)->delete();
        return redirect('/qb');
    }
}