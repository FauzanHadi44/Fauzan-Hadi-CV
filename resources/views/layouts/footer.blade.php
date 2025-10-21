<div class="fixed z-50 w-full h-16 max-w-lg -translate-x-1/2 border border-gray-500 rounded-full bottom-1 left-1/2" style="background-color: #2c3e50;">
    <div class="grid h-full max-w-lg grid-cols-5 mx-auto">
        <a href="{{ route('beranda') }}" data-tooltip-target="tooltip-home" type="button" 
           class="inline-flex flex-col items-center justify-center px-5 rounded-s-full hover:bg-gray-600 group transition-all duration-300 
                  {{ request()->routeIs('beranda') ? 'bg-gray-600 shadow-inner' : 'bg-transparent' }}" 
           aria-current="{{ request()->routeIs('beranda') ? 'page' : 'false' }}">
            <svg class="w-5 h-5 mb-1 transition-colors duration-300 
                       {{ request()->routeIs('beranda') ? 'text-white' : 'text-white' }} 
                       group-hover:text-gray-200" 
                 aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                <path d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z"/>
            </svg>
            <span class="sr-only">Home</span>
        </a>
        <div id="tooltip-home" role="tooltip" class="absolute z-10 invisible inline-block px-3 py-2 text-sm font-medium text-white transition-opacity duration-300 bg-gray-900 rounded-lg shadow-xs opacity-0 tooltip dark:bg-gray-700">
            Home
            <div class="tooltip-arrow" data-popper-arrow></div>
        </div>
        <a href="{{ route('kontak') }}" data-tooltip-target="tooltip-wallet" type="button" 
           class="inline-flex flex-col items-center justify-center px-5 hover:bg-gray-600 group transition-all duration-300
                  {{ request()->routeIs('kontak') ? 'bg-gray-600 shadow-inner' : 'bg-transparent' }}">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" 
                 class="w-5 h-5 mb-1 transition-colors duration-300 
                        {{ request()->routeIs('kontak') ? 'text-white' : 'text-white' }} 
                        group-hover:text-gray-200">
                <path fill-rule="evenodd" d="M1.5 4.5a3 3 0 0 1 3-3h1.372c.86 0 1.61.586 1.819 1.42l1.105 4.423a1.875 1.875 0 0 1-.694 1.955l-1.293.97c-.135.101-.164.249-.126.352a11.285 11.285 0 0 0 6.697 6.697c.103.038.25.009.352-.126l.97-1.293a1.875 1.875 0 0 1 1.955-.694l4.423 1.105c.834.209 1.42.959 1.42 1.82V19.5a3 3 0 0 1-3 3h-2.25C8.552 22.5 1.5 15.448 1.5 6.75V4.5Z" clip-rule="evenodd" />
            </svg>
            <span class="sr-only">Contact</span>
        </a>
        <div id="tooltip-wallet" role="tooltip" class="absolute z-10 invisible inline-block px-3 py-2 text-sm font-medium text-white transition-opacity duration-300 bg-gray-900 rounded-lg shadow-xs opacity-0 tooltip dark:bg-gray-700">
            Contact Me
            <div class="tooltip-arrow" data-popper-arrow></div>
        </div>
        <div class="flex items-center justify-center">
            <button data-tooltip-target="tooltip-new" type="button" 
                    class="inline-flex items-center justify-center w-10 h-10 font-medium rounded-full group 
                           focus:ring-4 focus:ring-gray-300 focus:outline-none 
                           hover:scale-110 transition-all duration-300 hover:shadow-lg bg-gray-600 hover:bg-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" 
                     class="size-6 text-white group-hover:text-gray-200 transition-colors duration-300">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.05 4.575a1.575 1.575 0 1 0-3.15 0v3m3.15-3v-1.5a1.575 1.575 0 0 1 3.15 0v1.5m-3.15 0 .075 5.925m3.075.75V4.575m0 0a1.575 1.575 0 0 1 3.15 0V15M6.9 7.575a1.575 1.575 0 1 0-3.15 0v8.175a6.75 6.75 0 0 0 6.75 6.75h2.018a5.25 5.25 0 0 0 3.712-1.538l1.732-1.732a5.25 5.25 0 0 0 1.538-3.712l.003-2.024a.668.668 0 0 1 .198-.471 1.575 1.575 0 1 0-2.228-2.228 3.818 3.818 0 0 0-1.12 2.687M6.9 7.575V12m6.27 4.318A4.49 4.49 0 0 1 16.35 15m.002 0h-.002" />
                </svg>
                <span class="sr-only">Hello👋😍</span>
            </button>
        </div>
        <div id="tooltip-new" role="tooltip" class="absolute z-10 invisible inline-block px-3 py-2 text-sm font-medium text-white transition-opacity duration-300 bg-gray-900 rounded-lg shadow-xs opacity-0 tooltip dark:bg-gray-700">
            Hello👋😍
            <div class="tooltip-arrow" data-popper-arrow></div>
        </div>
        <a href="{{ route('projek') }}" data-tooltip-target="tooltip-settings" type="button" 
           class="inline-flex flex-col items-center justify-center px-5 hover:bg-gray-600 group transition-all duration-300
                  {{ request()->routeIs('projek') ? 'bg-gray-600 shadow-inner' : 'bg-transparent' }}">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" 
                 class="w-5 h-5 mb-1 transition-colors duration-300 
                        {{ request()->routeIs('projek') ? 'text-white' : 'text-white' }} 
                        group-hover:text-gray-200">
                <path d="M19.5 21a3 3 0 0 0 3-3v-4.5a3 3 0 0 0-3-3h-15a3 3 0 0 0-3 3V18a3 3 0 0 0 3 3h15ZM1.5 10.146V6a3 3 0 0 1 3-3h5.379a2.25 2.25 0 0 1 1.59.659l2.122 2.121c.14.141.331.22.53.22H19.5a3 3 0 0 1 3 3v1.146A4.483 4.483 0 0 0 19.5 9h-15a4.483 4.483 0 0 0-3 1.146Z" />
            </svg>
            <span class="sr-only">Projects</span>
        </a>
        <div id="tooltip-settings" role="tooltip" class="absolute z-10 invisible inline-block px-3 py-2 text-sm font-medium text-white transition-opacity duration-300 bg-gray-900 rounded-lg shadow-xs opacity-0 tooltip dark:bg-gray-700">
            My Projects
            <div class="tooltip-arrow" data-popper-arrow></div>
        </div>
        <a href="{{ route('cv') }}" data-tooltip-target="tooltip-profile" type="button" 
           class="cursor-pointer inline-flex flex-col items-center justify-center px-5 rounded-e-full hover:bg-gray-600 group transition-all duration-300 hover:shadow-inner">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" 
                 class="w-5 h-5 mb-1 text-white group-hover:text-gray-200 transition-all duration-300 group-hover:animate-bounce">
                <path fill-rule="evenodd" d="M19.5 21a3 3 0 0 0 3-3V9a3 3 0 0 0-3-3h-5.379a.75.75 0 0 1-.53-.22L11.47 3.66A2.25 2.25 0 0 0 9.879 3H4.5a3 3 0 0 0-3 3v12a3 3 0 0 0 3 3h15Zm-6.75-10.5a.75.75 0 0 0-1.5 0v4.19l-1.72-1.72a.75.75 0 0 0-1.06 1.06l3 3a.75.75 0 0 0 1.06 0l3-3a.75.75 0 1 0-1.06-1.06l-1.72 1.72V10.5Z" clip-rule="evenodd" />
            </svg>
            <span class="sr-only">Download My Resume</span>
        </a>
        <div id="tooltip-profile" role="tooltip" class="absolute z-10 invisible inline-block px-3 py-2 text-sm font-medium text-white transition-opacity duration-300 bg-gray-900 rounded-lg shadow-xs opacity-0 tooltip dark:bg-gray-700">
            Download CV
            <div class="tooltip-arrow" data-popper-arrow></div>
        </div>
    </div>
</div>