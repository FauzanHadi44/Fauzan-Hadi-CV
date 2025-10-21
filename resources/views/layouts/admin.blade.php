<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin')</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    @yield('styles')
</head>
<body class="bg-gray-100">
    <!-- Top Navigation -->
    <nav class="bg-red-600 p-4 text-white flex justify-between items-center fixed top-0 left-0 right-0 z-50">
        <div class="flex items-center">
            <button data-drawer-target="sidebar-multi-level-sidebar" data-drawer-toggle="sidebar-multi-level-sidebar" aria-controls="sidebar-multi-level-sidebar" type="button" class="inline-flex items-center p-2 mr-3 text-sm text-white rounded-lg sm:hidden hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-300">
                <span class="sr-only">Open sidebar</span>
                <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path clip-rule="evenodd" fill-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"></path>
                </svg>
            </button>
            <h1 class="text-xl font-bold">Dashboard Admin</h1>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="bg-white text-red-600 px-4 py-2 rounded hover:bg-gray-100 transition duration-200">Logout</button>
        </form>
    </nav>

    <!-- Sidebar -->
    <aside id="sidebar-multi-level-sidebar" class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0" aria-label="Sidebar">
        <div class="h-full px-3 py-4 overflow-y-auto bg-white border-r border-gray-200">
            <!-- Sidebar Header -->
            <div class="flex items-center pb-4 mb-4 border-b border-gray-200">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2L3 7v11a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V7l-7-5z"/>
                        </svg>
                    </div>
                    <span class="ml-3 text-lg font-semibold text-gray-800">Admin Panel</span>
                </div>
            </div>
        
            <ul class="space-y-2 font-medium">
                <li>
                    <a href="{{ route('dashboard') }}" class="flex items-center p-3 text-gray-900 rounded-lg hover:bg-blue-50 hover:text-blue-700 group transition-all duration-300 ease-in-out {{ request()->routeIs('dashboard') ? 'bg-red-50 text-red-700 border-r-4 border-red-600' : '' }}">
                        <svg class="w-5 h-5 text-gray-500 transition-all duration-300 ease-in-out group-hover:text-blue-600 {{ request()->routeIs('dashboard') ? 'text-red-600' : '' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 21">
                            <path d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z"/>
                            <path d="M12.5 0c-.157 0-.311.01-.565.027A1 1 0 0 0 11 1.02V10h8.975a1 1 0 0 0 1-.935c.013-.188.028-.374.028-.565A8.51 8.51 0 0 0 12.5 0Z"/>
                        </svg>
                        <span class="ms-3">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.beranda.index') }}" class="flex items-center p-3 text-gray-900 rounded-lg hover:bg-blue-50 hover:text-blue-700 group transition-all duration-300 ease-in-out {{ request()->routeIs('admin.beranda.*') ? 'bg-red-50 text-red-700 border-r-4 border-red-600' : '' }}">
                        <svg class="w-5 h-5 text-gray-500 transition-all duration-300 ease-in-out group-hover:text-blue-600 {{ request()->routeIs('admin.beranda.*') ? 'text-red-600' : '' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2L3 7v11a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V7l-7-5z"/>
                        </svg>
                        <span class="ms-3">Kelola Beranda</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.kontak.index') }}" class="flex items-center p-3 text-gray-900 rounded-lg hover:bg-blue-50 hover:text-blue-700 group transition-all duration-300 ease-in-out {{ request()->routeIs('admin.kontak.*') ? 'bg-red-50 text-red-700 border-r-4 border-red-600' : '' }}">
                        <svg class="w-5 h-5 text-gray-500 transition-all duration-300 ease-in-out group-hover:text-blue-600 {{ request()->routeIs('admin.kontak.*') ? 'text-red-600' : '' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                        </svg>
                        <span class="ms-3">Kelola Kontak</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.projek.index') }}" class="flex items-center p-3 text-gray-900 rounded-lg hover:bg-blue-50 hover:text-blue-700 group transition-all duration-300 ease-in-out {{ request()->routeIs('admin.projek.*') ? 'bg-red-50 text-red-700 border-r-4 border-red-600' : '' }}">
                        <svg class="w-5 h-5 text-gray-500 transition-all duration-300 ease-in-out group-hover:text-blue-600 {{ request()->routeIs('admin.projek.*') ? 'text-red-600' : '' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                        </svg>
                        <span class="ms-3">Kelola Projek</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('beranda') }}" target="_blank" class="flex items-center p-3 text-gray-900 rounded-lg hover:bg-green-50 hover:text-green-700 group transition-all duration-300 ease-in-out">
                        <svg class="w-5 h-5 text-gray-500 transition-all duration-300 ease-in-out group-hover:text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                        </svg>
                        <span class="ms-3">Lihat Website</span>
                        <svg class="w-4 h-4 ml-auto" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </a>
                </li>
            </ul>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
    @yield('scripts')
</body>
</html>