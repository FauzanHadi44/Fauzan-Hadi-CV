@extends('layouts.admin')

@section('title', 'Edit Data Beranda')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Data Beranda</h1>
        <a href="{{ route('admin.beranda.index') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200">
            Kembali ke Kelola Beranda
        </a>
    </div>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.beranda.update', $beranda->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <label for="greeting" class="block text-sm font-medium text-gray-700 mb-1">Greeting *</label>
                        <input type="text" id="greeting" name="greeting" value="{{ old('greeting', $beranda->greeting) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $beranda->title) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description *</label>
                        <textarea id="description" name="description" rows="6" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ old('description', $beranda->description) }}</textarea>
                    </div>
                    
                    <div>
                        <label for="contact_button_text" class="block text-sm font-medium text-gray-700 mb-1">Contact Button Text *</label>
                        <input type="text" id="contact_button_text" name="contact_button_text" value="{{ old('contact_button_text', $beranda->contact_button_text) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    
                    <div>
                        <label for="cv_button_text" class="block text-sm font-medium text-gray-700 mb-1">CV Button Text *</label>
                        <input type="text" id="cv_button_text" name="cv_button_text" value="{{ old('cv_button_text', $beranda->cv_button_text) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label for="profile_image" class="block text-sm font-medium text-gray-700 mb-1">Profile Image</label>
                        @if($beranda->profile_image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $beranda->profile_image) }}" alt="Current Profile" class="w-32 h-32 object-cover rounded-full">
                                <p class="text-sm text-gray-500 mt-1">Gambar saat ini</p>
                            </div>
                        @endif
                        <input type="file" id="profile_image" name="profile_image" accept="image/*" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-sm text-gray-500 mt-1">Format: JPEG, PNG, JPG, GIF. Maksimal 2MB</p>
                    </div>
                    
                    <div>
                        <label for="cv_file_path" class="block text-sm font-medium text-gray-700 mb-1">CV File</label>
                        @if($beranda->cv_file_path)
                            <div class="mb-2">
                                <a href="{{ asset('storage/' . $beranda->cv_file_path) }}" target="_blank" class="text-blue-500 hover:text-blue-600">Download CV saat ini</a>
                            </div>
                        @endif
                        <input type="file" id="cv_file_path" name="cv_file_path" accept=".pdf" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-sm text-gray-500 mt-1">Format: PDF. Maksimal 2MB</p>
                    </div>
                    
                    <div>
                        <label for="instagram_url" class="block text-sm font-medium text-gray-700 mb-1">Instagram URL</label>
                        <input type="url" id="instagram_url" name="instagram_url" value="{{ old('instagram_url', $beranda->instagram_url) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label for="linkedin_url" class="block text-sm font-medium text-gray-700 mb-1">LinkedIn URL</label>
                        <input type="url" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url', $beranda->linkedin_url) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label for="github_url" class="block text-sm font-medium text-gray-700 mb-1">GitHub URL</label>
                        <input type="url" id="github_url" name="github_url" value="{{ old('github_url', $beranda->github_url) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $beranda->is_active) ? 'checked' : '' }} 
                                   class="mr-2 rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <span class="text-sm font-medium text-gray-700">Aktif</span>
                        </label>
                    </div>
                </div>
            </div>
            
            <div class="mt-6 flex space-x-4">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg transition duration-200">
                    Update Data
                </button>
                <a href="{{ route('admin.beranda.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition duration-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection