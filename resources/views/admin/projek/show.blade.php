@extends('layouts.admin')

@section('title', 'Detail Projek')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Detail Projek</h1>
            <div class="flex space-x-2">
                <a href="{{ route('admin.projek.edit', $projek->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-md transition-colors">
                    <i class="bi bi-pencil me-2"></i>Edit
                </a>
                <a href="{{ route('admin.projek.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition-colors">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Projek</label>
                    <p class="text-lg font-semibold text-gray-900">{{ \Carbon\Carbon::parse($projek->tanggal_projek)->format('d F Y') }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Projek</label>
                    <p class="text-lg font-semibold text-gray-900">{{ $projek->judul_projek }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">URL Projek</label>
                    @if($projek->url_projek)
                        <a href="{{ $projek->url_projek }}" target="_blank" class="text-blue-600 hover:text-blue-800 break-all">
                            {{ $projek->url_projek }}
                            <i class="bi bi-box-arrow-up-right ml-1"></i>
                        </a>
                    @else
                        <p class="text-gray-500">Tidak ada URL</p>
                    @endif
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    @if($projek->is_active)
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                            <i class="bi bi-check-circle me-1"></i>Aktif
                        </span>
                    @else
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">
                            <i class="bi bi-x-circle me-1"></i>Tidak Aktif
                        </span>
                    @endif
                </div>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Projek</label>
                    <div class="bg-gray-50 p-4 rounded-md">
                        <p class="text-gray-900 leading-relaxed whitespace-pre-line">{{ $projek->description_projek }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-8 pt-6 border-t border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-500">
                <div>
                    <span class="font-medium">Dibuat:</span> {{ $projek->created_at->format('d F Y, H:i') }}
                </div>
                <div>
                    <span class="font-medium">Terakhir diupdate:</span> {{ $projek->updated_at->format('d F Y, H:i') }}
                </div>
            </div>
        </div>
        
        <div class="mt-6 flex justify-end space-x-3">
            <form action="{{ route('admin.projek.destroy', $projek->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus projek ini? Tindakan ini tidak dapat dibatalkan.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md transition-colors">
                    <i class="bi bi-trash me-2"></i>Hapus Projek
                </button>
            </form>
        </div>
    </div>
</div>
@endsection