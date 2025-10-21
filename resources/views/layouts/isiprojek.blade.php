<div class="mx-auto max-w-screen-xl px-4 pt-3 pb-6 sm:px-6 lg:px-8 transition-all duration-300 hover:bg-gray-800/30 rounded-lg hover:shadow-lg">
    <div>
        <h1 class="text-3xl font-bold text-white sm:text-3xl relative inline-block" data-translate>
            My Projects
            <span class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-gray-500 to-gray-700 transform origin-left transition-transform duration-300 group-hover:scale-x-100"></span>
        </h1>
        <p class="mt-2 max-w-md text-gray-300 pb-8" data-translate>
            Here are some of the projects I've worked on.
        </p>
    </div>

    @if($projeks->count() > 0)
    <ol class="relative border-s border-gray-500 items-center">                  
        @foreach($projeks as $index => $projek)
        <li class="{{ $loop->last ? 'ms-4' : 'mb-10 ms-4' }}">
            <div class="absolute w-3 h-3 bg-gray-600 rounded-full mt-1.5 -start-1.5 border border-gray-800 bg-gray-700"></div>
            <time class="mb-1 text-sm font-normal leading-none text-gray-400">{{ \Carbon\Carbon::parse($projek->tanggal_projek)->format('F Y') }}</time>
            <h3 class="text-lg font-semibold text-white">{{ $projek->judul_projek }}</h3>
            <p class="{{ $projek->url_projek ? 'mb-4' : '' }} text-base font-normal text-gray-300 text-justify">{{ $projek->description_projek }}</p>
            @if($projek->url_projek)
            <a href="{{ $projek->url_projek }}" target="_blank" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gray-800 border border-gray-600 rounded-lg hover:bg-gray-700 hover:text-gray-300 focus:z-10 focus:ring-4 focus:outline-none focus:ring-gray-700" data-translate>Learn more <svg class="w-3 h-3 ms-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                </svg>
            </a>
            @endif
        </li>
        @endforeach
    </ol>
    @else
    <div class="mt-8 flex flex-col items-center justify-center py-16 px-4 text-center">
        <svg class="w-24 h-24 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"></path>
        </svg>
        <h3 class="text-xl font-medium text-white" data-translate>Coming Soon</h3>
        <p class="text-gray-300 mt-2 max-w-md" data-translate>
            I'm currently working on some exciting projects. Check back soon to see my latest work!
        </p>
    </div>
    @endif
</div>