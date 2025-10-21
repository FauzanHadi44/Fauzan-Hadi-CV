<div class="mx-auto max-w-screen-xl px-4 pt-3 pb-6 sm:px-6 lg:px-8 transition-all duration-300 hover:bg-gray-800/30 rounded-lg hover:shadow-lg">
    <div>
        <h1 class="text-3xl font-bold text-white sm:text-3xl relative inline-block" data-translate>
            Contacts
            <span class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-gray-500 to-gray-700 transform origin-left transition-transform duration-300 group-hover:scale-x-100"></span>
        </h1>
        <p class="mt-2 max-w-md text-gray-300" data-translate>
            If you're interested in collaborating, have any questions, or would like to discuss a project, feel free to reach out to me through any social media.
        </p>
    </div>
    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @forelse($kontak as $item)
        <div class="max-w-sm p-6 bg-gray-800 border border-gray-600 rounded-lg shadow-sm hover:bg-gray-700 hover:shadow-lg transition-all duration-300">
            <div class="mb-3">
                <i class="{{ $item->icon_kotak }} text-4xl text-gray-300"></i>
            </div>
            <a href="{{ $item->url_kotak }}" target="_blank">
                <h5 class="mb-2 text-2xl font-semibold tracking-tight text-white hover:text-gray-300 transition-colors" data-translate>{{ $item->judul_kotak }}</h5>
            </a>
            <p class="mb-3 font-normal text-gray-300" data-translate>{{ $item->description_kotak }}</p>
            <a href="{{ $item->url_kotak }}" target="_blank" class="inline-flex font-medium items-center text-gray-300 hover:underline hover:text-white transition-colors">
                Visit {{ $item->judul_kotak }}
                <svg class="w-3 h-3 ms-2.5 rtl:rotate-[270deg]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 18">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11v4.833A1.166 1.166 0 0 1 13.833 17H2.167A1.167 1.167 0 0 1 1 15.833V4.167A1.166 1.166 0 0 1 2.167 3h4.618m4.447-2H17v5.768M9.111 8.889l7.778-7.778"/>
                </svg>
            </a>
        </div>
        @empty
        <div class="col-span-full text-center py-8">
            <p class="text-gray-500 dark:text-gray-400" data-translate>No contacts available at the moment.</p>
        </div>
        @endforelse
    </div>
</div>