@extends('layouts.admin')

@section('title', 'Admin - Kelola Beranda')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Kelola Data Beranda</h1>
        @if(!$beranda)
            <a href="{{ route('admin.beranda.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200">
                Tambah Data Beranda
            </a>
        @endif
    </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($beranda)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Greeting</label>
                        <p class="text-gray-900 bg-gray-50 p-3 rounded">{{ $beranda->greeting }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <p class="text-gray-900 bg-gray-50 p-3 rounded">{{ $beranda->title }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <p class="text-gray-900 bg-gray-50 p-3 rounded text-justify">{{ $beranda->description }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Contact Button Text</label>
                        <p class="text-gray-900 bg-gray-50 p-3 rounded">{{ $beranda->contact_button_text }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">CV Button Text</label>
                        <p class="text-gray-900 bg-gray-50 p-3 rounded">{{ $beranda->cv_button_text }}</p>
                    </div>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Profile Image</label>
                        @if($beranda->profile_image)
                            <img src="{{ asset('storage/' . $beranda->profile_image) }}" alt="Profile" class="w-32 h-32 object-cover rounded-full">
                        @else
                            <p class="text-gray-500">Tidak ada gambar</p>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">CV File</label>
                        @if($beranda->cv_file_path)
                            <a href="{{ asset('storage/' . $beranda->cv_file_path) }}" target="_blank" class="text-blue-500 hover:text-blue-600">Download CV</a>
                        @else
                            <p class="text-gray-500">Tidak ada file CV</p>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Social Media</label>
                        <div class="space-y-2">
                            <p><strong>Instagram:</strong> <a href="{{ $beranda->instagram_url }}" class="text-blue-500">{{ $beranda->instagram_url }}</a></p>
                            <p><strong>LinkedIn:</strong> <a href="{{ $beranda->linkedin_url }}" class="text-blue-500">{{ $beranda->linkedin_url }}</a></p>
                            <p><strong>GitHub:</strong> <a href="{{ $beranda->github_url }}" class="text-blue-500">{{ $beranda->github_url }}</a></p>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <span class="px-2 py-1 rounded text-sm {{ $beranda->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $beranda->is_active ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="mt-6 flex space-x-4">
                <a href="{{ route('admin.beranda.edit', $beranda->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition duration-200">
                    Edit Data
                </a>
                <form action="{{ route('admin.beranda.destroy', $beranda->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition duration-200">
                        Hapus Data
                    </button>
                </form>
            </div>
        @else
            <div class="text-center py-8">
                <p class="text-gray-500 mb-4">Belum ada data beranda. Silakan tambah data terlebih dahulu.</p>
                <a href="{{ route('admin.beranda.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg transition duration-200">
                    Tambah Data Beranda
                </a>
            </div>
        @endif
    </div>
</div>
@endsection