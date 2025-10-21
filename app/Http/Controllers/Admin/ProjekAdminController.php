<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Projek;
use Illuminate\Support\Facades\Storage;

class ProjekAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projeks = Projek::orderBy('tanggal_projek', 'desc')->get();
        return view('admin.projek.index', compact('projeks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.projek.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_projek' => 'required|date',
            'judul_projek' => 'required|string|max:255',
            'description_projek' => 'required|string',
            'url_projek' => 'nullable|url',
        ]);

        // Handle checkbox is_active - jika tidak dicentang, set ke false
        $validated['is_active'] = $request->has('is_active') ? true : false;

        Projek::create($validated);

        return redirect()->route('admin.projek.index')->with('success', 'Data projek berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $projek = Projek::findOrFail($id);
        return view('admin.projek.show', compact('projek'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $projek = Projek::findOrFail($id);
        return view('admin.projek.edit', compact('projek'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $projek = Projek::findOrFail($id);
        
        $validated = $request->validate([
            'tanggal_projek' => 'required|date',
            'judul_projek' => 'required|string|max:255',
            'description_projek' => 'required|string',
            'url_projek' => 'nullable|url',
        ]);

        // Handle checkbox is_active - jika tidak dicentang, set ke false
        $validated['is_active'] = $request->has('is_active') ? true : false;

        $projek->update($validated);

        return redirect()->route('admin.projek.index')->with('success', 'Data projek berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $projek = Projek::findOrFail($id);
        
        $projek->delete();
        
        return redirect()->route('admin.projek.index')->with('success', 'Data projek berhasil dihapus!');
    }

    /**
     * Toggle the active status of the specified resource.
     */
    public function toggleStatus(string $id)
    {
        $projek = Projek::findOrFail($id);
        
        $projek->is_active = !$projek->is_active;
        $projek->save();
        
        $status = $projek->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        return redirect()->route('admin.projek.index')->with('success', "Projek berhasil {$status}!");
    }
}
