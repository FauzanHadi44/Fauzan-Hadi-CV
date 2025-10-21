<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Beranda;
use Illuminate\Support\Facades\Storage;

class BerandaAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $beranda = Beranda::first();
        return view('admin.beranda.index', compact('beranda'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.beranda.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'greeting' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'contact_button_text' => 'required|string|max:255',
            'cv_button_text' => 'required|string|max:255',
            'cv_file_path' => 'nullable|file|mimes:pdf|max:2048',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'instagram_url' => 'nullable|url',
            'linkedin_url' => 'nullable|url',
            'github_url' => 'nullable|url',
        ]);

        // Handle checkbox is_active - jika tidak dicentang, set ke false
        $validated['is_active'] = $request->has('is_active') ? true : false;

        // Handle file uploads
        if ($request->hasFile('cv_file_path')) {
            $validated['cv_file_path'] = $request->file('cv_file_path')->store('cv', 'public');
        }

        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')->store('profil', 'public');
        }

        Beranda::create($validated);

        return redirect()->route('admin.beranda.index')->with('success', 'Data beranda berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $beranda = Beranda::findOrFail($id);
        return view('admin.beranda.show', compact('beranda'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $beranda = Beranda::findOrFail($id);
        return view('admin.beranda.edit', compact('beranda'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $beranda = Beranda::findOrFail($id);
        
        $validated = $request->validate([
            'greeting' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'contact_button_text' => 'required|string|max:255',
            'cv_button_text' => 'required|string|max:255',
            'cv_file_path' => 'nullable|file|mimes:pdf|max:2048',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'instagram_url' => 'nullable|url',
            'linkedin_url' => 'nullable|url',
            'github_url' => 'nullable|url',
        ]);

        // Handle checkbox is_active - jika tidak dicentang, set ke false
        $validated['is_active'] = $request->has('is_active') ? true : false;

        // Handle file uploads
        if ($request->hasFile('cv_file_path')) {
            // Delete old file if exists
            if ($beranda->cv_file_path) {
                Storage::disk('public')->delete($beranda->cv_file_path);
            }
            $validated['cv_file_path'] = $request->file('cv_file_path')->store('cv', 'public');
        }

        if ($request->hasFile('profile_image')) {
            // Delete old file if exists
            if ($beranda->profile_image) {
                Storage::disk('public')->delete($beranda->profile_image);
            }
            $validated['profile_image'] = $request->file('profile_image')->store('profil', 'public');
        }

        $beranda->update($validated);

        return redirect()->route('admin.beranda.index')->with('success', 'Data beranda berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $beranda = Beranda::findOrFail($id);
        
        // Delete associated files
        if ($beranda->cv_file_path) {
            Storage::disk('public')->delete($beranda->cv_file_path);
        }
        if ($beranda->profile_image) {
            Storage::disk('public')->delete($beranda->profile_image);
        }
        
        $beranda->delete();
        
        return redirect()->route('admin.beranda.index')->with('success', 'Data beranda berhasil dihapus!');
    }
}
