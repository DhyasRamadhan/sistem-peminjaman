<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ruang;

class RuangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Ruang::latest()->get();
        return view('ruang.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ruang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ruang' => 'required',
            'kapasitas' => 'required|integer|min:1',
            'gedung' => 'required',
            'lantai' => 'required|integer|min:1',
            'status' => 'required|in:tersedia,maintenance'
        ]);

        Ruang::create($validated);

        return redirect()->route('ruang.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Ruang::findOrFail($id);
        return view('ruang.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Ruang::findOrFail($id);
        return view('ruang.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Ruang::findOrFail($id);

        $validated = $request->validate([
            'nama_ruang' => 'required',
            'kapasitas' => 'required|integer|min:1',
            'gedung' => 'required',
            'lantai' => 'required|integer|min:1',
            'status' => 'required|in:tersedia,maintenance'
        ]);

        $data->update($validated);

        return redirect()->route('ruang.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Ruang::findOrFail($id);
        $data->delete();

        return redirect()->route('ruang.index');
    }
}
