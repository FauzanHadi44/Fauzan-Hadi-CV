@extends('layouts.admin')

@section('title', 'Detail Kontak')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Detail Kontak</h1>
            <div class="flex space-x-2">
                <a href="{{ route('admin.kontak.edit', $kontak->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-md transition-colors">
                    <i class="bi bi-pencil me-2"></i>Edit
                </a>
                <a href="{{ route('admin.kontak.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition-colors">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Kontak</label>
                    <p class="text-lg font-semibold text-gray-900">{{ $kontak->judul_kotak }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Icon</label>
                    <div class="flex items-center space-x-3">
                        <i class="{{ $kontak->icon_kotak }} text-4xl text-gray-600"></i>
                        <code class="bg-gray-100 px-2 py-1 rounded text-sm">{{ $kontak->icon_kotak }}</code>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">URL</label>
                    @if($kontak->url_kotak)
                        <a href="{{ $kontak->url_kotak }}" target="_blank" class="text-blue-600 hover:text-blue-800 break-all">
                            {{ $kontak->url_kotak }}
                            <i class="bi bi-box-arrow-up-right ml-1"></i>
                        </a>
                    @else
                        <p class="text-gray-500">Tidak ada URL</p>
                    @endif
                </div>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <p class="text-gray-900 leading-relaxed">{{ $kontak->description_kotak }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $kontak->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $kontak->is_active ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dibuat</label>
                    <p class="text-gray-900">{{ $kontak->created_at->format('d M Y H:i') }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Terakhir Diupdate</label>
                    <p class="text-gray-900">{{ $kontak->updated_at->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>
        
        <!-- Preview Card -->
        <div class="mt-8">
            <label class="block text-sm font-medium text-gray-700 mb-3">Preview Tampilan di Website</label>
            <div class="max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-lg transition-shadow duration-300">
                <div class="mb-3">
                    <i class="{{ $kontak->icon_kotak }} text-4xl text-gray-500"></i>
                </div>
                <a href="{{ $kontak->url_kotak }}" target="_blank">
                    <h5 class="mb-2 text-2xl font-semibold tracking-tight text-gray-900 hover:text-blue-600 transition-colors">{{ $kontak->judul_kotak }}</h5>
                </a>
                <p class="mb-3 font-normal text-gray-500">{{ $kontak->description_kotak }}</p>
                <a href="{{ $kontak->url_kotak }}" target="_blank" class="inline-flex font-medium items-center text-gray-800 hover:underline hover:text-blue-600 transition-colors">
                    Visit {{ $kontak->judul_kotak }}
                    <svg class="w-3 h-3 ms-2.5 rtl:rotate-[270deg]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 18">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11v4.833A1.166 1.166 0 0 1 13.833 17H2.167A1.167 1.167 0 0 1 1 15.833V4.167A1.166 1.166 0 0 1 2.167 3h4.618m4.447-2H17v5.768M9.111 8.889l7.778-7.778"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection