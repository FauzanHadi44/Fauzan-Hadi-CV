@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

@if (session('success'))
    <div class="bg-green-500 text-white p-3 rounded-lg mb-4 font-semibold">
        {{ session('success') }}
    </div>
@endif
<!-- Welcome Section -->
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-2">Selamat Datang, {{ Auth::user()->name ?? 'Admin' }}!</h2>
    <p class="text-gray-600">Kelola konten website Anda dengan mudah melalui dashboard admin ini.</p>
</div>
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <!-- Statistik Beranda -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2L3 7v11a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V7l-7-5z"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-lg font-semibold text-gray-800">Beranda</h3>
                    <p class="text-sm text-gray-600">Total: {{ $stats['beranda']['total'] }}</p>
                </div>
            </div>
        </div>
        <div class="space-y-2">
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Aktif:</span>
                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">{{ $stats['beranda']['aktif'] }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Tidak Aktif:</span>
                <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-sm font-medium">{{ $stats['beranda']['tidak_aktif'] }}</span>
            </div>
        </div>
    </div>
    
    <!-- Statistik Kontak -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-lg font-semibold text-gray-800">Kontak</h3>
                    <p class="text-sm text-gray-600">Total: {{ $stats['kontak']['total'] }}</p>
                </div>
            </div>
        </div>
        <div class="space-y-2">
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Aktif:</span>
                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">{{ $stats['kontak']['aktif'] }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Tidak Aktif:</span>
                <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-sm font-medium">{{ $stats['kontak']['tidak_aktif'] }}</span>
            </div>
        </div>
    </div>
    
    <!-- Statistik Projek -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-lg font-semibold text-gray-800">Projek</h3>
                    <p class="text-sm text-gray-600">Total: {{ $stats['projek']['total'] }}</p>
                </div>
            </div>
        </div>
        <div class="space-y-2">
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Aktif:</span>
                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">{{ $stats['projek']['aktif'] }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Tidak Aktif:</span>
                <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-sm font-medium">{{ $stats['projek']['tidak_aktif'] }}</span>
            </div>
        </div>
    </div>
</div>
<!-- Summary Statistics -->
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
    <h3 class="text-xl font-semibold text-gray-800 mb-4">Ringkasan Statistik</h3>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="text-center p-4 bg-gray-50 rounded-lg">
            <div class="text-2xl font-bold text-gray-800">{{ $stats['beranda']['total'] + $stats['kontak']['total'] + $stats['projek']['total'] }}</div>
            <div class="text-sm text-gray-600">Total Data</div>
        </div>
        <div class="text-center p-4 bg-green-50 rounded-lg">
            <div class="text-2xl font-bold text-green-600">{{ $stats['beranda']['aktif'] + $stats['kontak']['aktif'] + $stats['projek']['aktif'] }}</div>
            <div class="text-sm text-gray-600">Total Aktif</div>
        </div>
        <div class="text-center p-4 bg-red-50 rounded-lg">
            <div class="text-2xl font-bold text-red-600">{{ $stats['beranda']['tidak_aktif'] + $stats['kontak']['tidak_aktif'] + $stats['projek']['tidak_aktif'] }}</div>
            <div class="text-sm text-gray-600">Total Tidak Aktif</div>
        </div>
        <div class="text-center p-4 bg-blue-50 rounded-lg">
            <div class="text-2xl font-bold text-blue-600">{{ Auth::user()->name ?? 'Admin' }}</div>
            <div class="text-sm text-gray-600">Admin Aktif</div>
        </div>
    </div>
</div>
<!-- Quick Actions -->
<div class="bg-white rounded-lg shadow-sm p-6">
    <h3 class="text-xl font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.beranda.index') }}" class="block p-4 bg-blue-500 text-white rounded-lg hover:bg-blue-700 transition-all duration-300 ease-in-out transform hover:shadow-xl">
            <div class="flex items-center">
                <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 2L3 7v11a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V7l-7-5z"/>
                </svg>
                <div>
                    <div class="text-lg font-semibold">Kelola Beranda</div>
                    <div class="text-sm opacity-90">Atur konten halaman utama</div>
                </div>
            </div>
        </a>
        
        <a href="{{ route('admin.kontak.index') }}" class="block p-4 bg-orange-500 text-white rounded-lg hover:bg-orange-700 transition-all duration-300 ease-in-out transform hover:shadow-xl">
            <div class="flex items-center">
                <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                </svg>
                <div>
                    <div class="text-lg font-semibold">Kelola Kontak</div>
                    <div class="text-sm opacity-90">Atur informasi kontak</div>
                </div>
            </div>
        </a>
        
        <a href="{{ route('admin.projek.index') }}" class="block p-4 bg-purple-500 text-white rounded-lg hover:bg-purple-700 transition-all duration-300 ease-in-out transform hover:shadow-xl">
            <div class="flex items-center">
                <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                </svg>
                <div>
                    <div class="text-lg font-semibold">Kelola Projek</div>
                    <div class="text-sm opacity-90">Atur portfolio projek</div>
                </div>
            </div>
        </a>
    </div>
</div>



@endsection