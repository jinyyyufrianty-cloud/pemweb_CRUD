<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    // 1. READ: Menampilkan semua data & total mahasiswa
    public function index()
    {
        $dataMahasiswa  = DB::table('mahasiswa')->get();
        $totalMahasiswa = DB::table('mahasiswa')->count(); // Hitung jumlah baris

        return view('mahasiswa', [
            'mahasiswa' => $dataMahasiswa,
            'total'     => $totalMahasiswa,
            'editData'  => null
        ]);
    }

    // 2. CREATE: Menyimpan data baru ke database
    public function store(Request $request)
    {
        DB::table('mahasiswa')->insert([
            'nim'      => $request->nim,
            'nama'     => $request->nama,
            'jurusan'  => $request->jurusan,
            'angkatan' => $request->angkatan,
        ]);

        return redirect('/tabel-mahasiswa');
    }

    // 3. EDIT: Mengambil 1 data spesifik untuk ditampilkan di form edit
    public function edit($id)
    {
        $dataMahasiswa  = DB::table('mahasiswa')->get();
        $totalMahasiswa = DB::table('mahasiswa')->count();
        $satuMahasiswa  = DB::table('mahasiswa')->where('id', $id)->first();

        return view('mahasiswa', [
            'mahasiswa' => $dataMahasiswa,
            'total'     => $totalMahasiswa,
            'editData'  => $satuMahasiswa
        ]);
    }

    // 4. UPDATE: Menyimpan perubahan data berdasarkan ID
    public function update(Request $request, $id)
    {
        DB::table('mahasiswa')
            ->where('id', $id)
            ->update([
                'nim'      => $request->nim,
                'nama'     => $request->nama,
                'jurusan'  => $request->jurusan,
                'angkatan' => $request->angkatan,
            ]);

        return redirect('/tabel-mahasiswa');
    }

    // 5. DELETE: Menghapus data berdasarkan ID
    public function destroy($id)
    {
        DB::table('mahasiswa')
            ->where('id', $id)
            ->delete();

        return redirect('/tabel-mahasiswa');
    }
}