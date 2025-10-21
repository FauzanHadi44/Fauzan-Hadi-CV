@extends('layouts.admin')

@section('title', 'Edit Projek')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Edit Projek</h1>
            <a href="{{ route('admin.projek.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition-colors">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.projek.update', $projek->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <label for="tanggal_projek" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Projek *</label>
                        <input type="date" id="tanggal_projek" name="tanggal_projek" value="{{ old('tanggal_projek', $projek->tanggal_projek) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               required>
                    </div>
                    
                    <div>
                        <label for="judul_projek" class="block text-sm font-medium text-gray-700 mb-1">Judul Projek *</label>
                        <input type="text" id="judul_projek" name="judul_projek" value="{{ old('judul_projek', $projek->judul_projek) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               placeholder="Contoh: Website E-Commerce, Mobile App" required>
                    </div>
                    
                    <div>
                        <label for="url_projek" class="block text-sm font-medium text-gray-700 mb-1">URL Projek</label>
                        <input type="url" id="url_projek" name="url_projek" value="{{ old('url_projek', $projek->url_projek) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               placeholder="https://example.com">
                        <p class="text-sm text-gray-500 mt-1">URL demo atau repository projek (opsional)</p>
                    </div>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label for="description_projek" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Projek *</label>
                        <textarea id="description_projek" name="description_projek" rows="6" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                  placeholder="Jelaskan detail projek, teknologi yang digunakan, fitur utama, dll." required>{{ old('description_projek', $projek->description_projek) }}</textarea>
                    </div>
                    
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $projek->is_active) ? 'checked' : '' }} 
                                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-700">Aktifkan projek (tampilkan di halaman publik)</span>
                        </label>
                    </div>
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 pt-6 border-t">
                <a href="{{ route('admin.projek.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-md transition-colors">
                    Batal
                </a>
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-md transition-colors">
                    <i class="bi bi-save me-2"></i>Update Projek
                </button>
            </div>
        </form>
    </div>
</div>
@endsection