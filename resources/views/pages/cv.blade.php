@extends('layouts.master')

@section('title', 'CV - Fauzan Hadi')

@section('content')
<div class="min-h-screen py-8">
    <div class="max-w-6xl mx-auto px-4">
        <!-- Header Section -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-white mb-2">Curriculum Vitae</h1>
            <p class="text-gray-300 text-lg">Fauzan Hadi - Informatics Undergraduate Student</p>
            <div class="mt-4">
                <a href="{{ route('cv.download') }}" 
                   class="inline-flex items-center px-6 py-3 bg-gray-800 text-white font-medium rounded-lg hover:bg-gray-700 transition-colors duration-200 shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Download CV
                </a>
            </div>
        </div>

        <!-- PDF Viewer Container -->
        <div class="bg-white rounded-xl shadow-2xl overflow-hidden">
            <div class="bg-gray-100 px-6 py-4 border-b">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-800">CV Preview</h2>
                    <div class="flex space-x-2">
                        <button onclick="document.getElementById('cv-frame').contentWindow.print()" 
                                class="px-3 py-1 bg-gray-600 text-white text-sm rounded hover:bg-gray-700 transition-colors">
                            Print
                        </button>
                        <a href="{{ route('cv.view') }}" target="_blank" 
                           class="px-3 py-1 bg-gray-600 text-white text-sm rounded hover:bg-gray-700 transition-colors">
                            Full Screen
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- PDF Iframe -->
            <div class="relative">
                <iframe 
                    id="cv-frame"
                    src="{{ route('cv.view') }}" 
                    width="100%" 
                    height="800px" 
                    class="border-0 block">
                    <div class="flex items-center justify-center h-96 bg-gray-50">
                        <div class="text-center p-8">
                            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p class="text-gray-600 mb-4 text-lg">Browser Anda tidak mendukung tampilan PDF.</p>
                            <a href="{{ route('cv.download') }}" 
                               class="inline-flex items-center px-6 py-3 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition-colors duration-200">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Download CV
                            </a>
                        </div>
                    </div>
                </iframe>
            </div>
        </div>

        <!-- Additional Info Section -->
        <div class="mt-8 text-center">
            <p class="text-gray-400 text-sm">
                Jika Anda mengalami masalah dalam melihat CV, silakan 
                <a href="{{ route('cv.download') }}" class="text-gray-400 hover:text-gray-300 underline">download file PDF</a> 
                atau buka dalam 
                <a href="{{ route('cv.view') }}" target="_blank" class="text-gray-400 hover:text-gray-300 underline">tab baru</a>.
            </p>
        </div>
    </div>
</div>
@endsection