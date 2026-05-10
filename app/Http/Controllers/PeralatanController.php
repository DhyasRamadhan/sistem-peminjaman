<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peralatan;

class PeralatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Peralatan::latest()->get();
        return view('peralatan.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('peralatan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_peralatan' => 'required|unique:peralatans',
            'nama_peralatan' => 'required',
            'stok' => 'required|integer|min:1',
            'kategori' => 'required'
        ]);

        Peralatan::create($validated);

        return redirect()->route('peralatan.index')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Peralatan::findOrFail($id);
        return view('peralatan.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Peralatan::findOrFail($id);
        return view('peralatan.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Peralatan::findOrFail($id);

        $validated = $request->validate([
            'kode_peralatan' => 'required|unique:peralatans,kode_peralatan,' . $id,
            'nama_peralatan' => 'required',
            'stok' => 'required|integer|min:1',
            'kategori' => 'required'
        ]);

        $data->update($validated);

        return redirect()->route('peralatan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Peralatan::findOrFail($id);
        $data->delete();

        return redirect()->route('peralatan.index');
    }
}
