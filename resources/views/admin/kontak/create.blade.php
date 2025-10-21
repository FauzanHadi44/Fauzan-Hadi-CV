@extends('layouts.admin')

@section('title', 'Tambah Kontak')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Tambah Kontak Baru</h1>
            <a href="{{ route('admin.kontak.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition-colors">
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

        <form action="{{ route('admin.kontak.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <label for="judul_kotak" class="block text-sm font-medium text-gray-700 mb-1">Judul Kontak *</label>
                        <input type="text" id="judul_kotak" name="judul_kotak" value="{{ old('judul_kotak') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               placeholder="Contoh: Instagram, LinkedIn, Email" required>
                    </div>
                    
                    <div>
                        <label for="icon_kotak" class="block text-sm font-medium text-gray-700 mb-1">Icon Bootstrap *</label>
                        <input type="text" id="icon_kotak" name="icon_kotak" value="{{ old('icon_kotak') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               placeholder="Contoh: bi bi-instagram, bi bi-linkedin" required>
                        <p class="text-sm text-gray-500 mt-1">Gunakan class Bootstrap Icons. Lihat: <a href="https://icons.getbootstrap.com/" target="_blank" class="text-blue-600 hover:text-blue-800">Bootstrap Icons</a></p>
                    </div>
                    
                    <div>
                        <label for="url_kotak" class="block text-sm font-medium text-gray-700 mb-1">URL</label>
                        <input type="url" id="url_kotak" name="url_kotak" value="{{ old('url_kotak') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               placeholder="https://example.com">
                    </div>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label for="description_kotak" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi *</label>
                        <textarea id="description_kotak" name="description_kotak" rows="4" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                  placeholder="Deskripsi singkat tentang kontak ini" required>{{ old('description_kotak') }}</textarea>
                    </div>
                    
                    <div>
                        <label for="is_active" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <div class="flex items-center">
                            <input type="checkbox" id="is_active" name="is_active" value="1" 
                                   {{ old('is_active', true) ? 'checked' : '' }}
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-700">
                                Aktif (tampilkan di halaman kontak)
                            </label>
                        </div>
                    </div>
                    
                    <!-- Preview Icon -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Preview Icon</label>
                        <div class="border border-gray-300 rounded-md p-4 bg-gray-50">
                            <i id="icon-preview" class="text-4xl text-gray-400"></i>
                            <p class="text-sm text-gray-500 mt-2">Icon akan muncul di sini saat Anda mengetik class icon</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.kontak.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-md transition-colors">
                    Batal
                </a>
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-md transition-colors">
                    <i class="bi bi-save me-2"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Preview icon saat mengetik
document.getElementById('icon_kotak').addEventListener('input', function() {
    const iconClass = this.value;
    const preview = document.getElementById('icon-preview');
    preview.className = iconClass + ' text-4xl text-gray-600';
});

// Set initial preview if there's old value
window.addEventListener('load', function() {
    const iconInput = document.getElementById('icon_kotak');
    if (iconInput.value) {
        const preview = document.getElementById('icon-preview');
        preview.className = iconInput.value + ' text-4xl text-gray-600';
    }
});
</script>
@endsection