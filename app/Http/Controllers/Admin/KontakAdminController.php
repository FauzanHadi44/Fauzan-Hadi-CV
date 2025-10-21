<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kontak;
use Illuminate\Support\Facades\Storage;

class KontakAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kontaks = Kontak::orderBy('created_at', 'desc')->get();
        return view('admin.kontak.index', compact('kontaks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.kontak.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_kotak' => 'required|string|max:255',
            'icon_kotak' => 'required|string|max:255',
            'description_kotak' => 'required|string',
            'url_kotak' => 'nullable|url',
        ]);

        // Handle checkbox is_active - jika tidak dicentang, set ke false
        $validated['is_active'] = $request->has('is_active') ? true : false;

        Kontak::create($validated);

        return redirect()->route('admin.kontak.index')->with('success', 'Data kontak berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kontak = Kontak::findOrFail($id);
        return view('admin.kontak.show', compact('kontak'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kontak = Kontak::findOrFail($id);
        return view('admin.kontak.edit', compact('kontak'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kontak = Kontak::findOrFail($id);
        
        $validated = $request->validate([
            'judul_kotak' => 'required|string|max:255',
            'icon_kotak' => 'required|string|max:255',
            'description_kotak' => 'required|string',
            'url_kotak' => 'nullable|url',
        ]);

        // Handle checkbox is_active - jika tidak dicentang, set ke false
        $validated['is_active'] = $request->has('is_active') ? true : false;

        $kontak->update($validated);

        return redirect()->route('admin.kontak.index')->with('success', 'Data kontak berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kontak = Kontak::findOrFail($id);
        
        $kontak->delete();
        
        return redirect()->route('admin.kontak.index')->with('success', 'Data kontak berhasil dihapus!');
    }

    /**
     * Toggle the active status of the specified resource.
     */
    public function toggleStatus(string $id)
    {
        $kontak = Kontak::findOrFail($id);
        
        $kontak->is_active = !$kontak->is_active;
        $kontak->save();
        
        $status = $kontak->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        return redirect()->route('admin.kontak.index')->with('success', "Kontak berhasil {$status}!");
    }
}
