<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjam;

class PeminjamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Peminjam::latest()->get();
        return view('peminjam.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('peminjam.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'nim_nik' => 'required|unique:peminjams',
            'no_hp' => 'required',
            'jenis_akun' => 'required|in:mahasiswa,dosen'
        ]);

        Peminjam::create($validated);

        return redirect()->route('peminjam.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Peminjam::findOrFail($id);
        return view('peminjam.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Peminjam::findOrFail($id);
        return view('peminjam.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Peminjam::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required',
            'nim_nik' => 'required|unique:peminjams,nim_nik,' . $id,
            'no_hp' => 'required',
            'jenis_akun' => 'required|in:mahasiswa,dosen'
        ]);

        $data->update($validated);

        return redirect()->route('peminjam.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Peminjam::findOrFail($id);
        $data->delete();

        return redirect()->route('peminjam.index');
    }
}
