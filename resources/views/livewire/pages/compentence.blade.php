<x-section>

    <div>

        <x-headings level="1">
            <x-slot name="tag">{{ $competence->keyword }}</x-slot>
            {!! $competence->name !!}
        </x-headings>


        <div class="w-full">
            <p class="!font-medium">{!! $competence->description !!}</p>
        </div>



        <div class="w-full mt-8" data-aos="fade-up" data-aos-delay="200">
            <div class="w-full mb-8 sm:mb-0 sm:w-1/2 float-right ml-8 relative">
                <img src="{{ $competence->getFirstMediaUrl('titleimage', 'article_header') }}" class="w-full aspect-video object-cover" alt="{{ $competence->name }}"/>
                <div class="absolute bottom-0 left-0 w-[20%] h-full hidden sm:block">
                    <svg @class(['text-white dark:text-logo-950 h-full w-auto z-[9999] relative']) fill="currentColor" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 85.3 501">
                        <polygon points="0 501 0 501 0 0 85.3 0 0 501"/>
                    </svg>
                </div>
            </div>
            <div class="competence-body">{!! \App\Services\HtmlLists::normalize($competence->body) !!}</div>
        </div>

        @if($neighbours->isNotEmpty())
            {{-- clear-both: the picture above floats and can be taller than a short text. --}}
            <div class="clear-both pt-12">
                <h2 @class([
                    'text-xl font-bold dark:text-white',
                    'text-logo-500' => ! \Illuminate\Support\Facades\Route::is('technik.*', 'makler.*'),
                    'text-technik-700' => \Illuminate\Support\Facades\Route::is('technik.*'),
                    'text-makler-500' => \Illuminate\Support\Facades\Route::is('makler.*'),
                ]) data-aos="fade" data-aos-once="true">{{ __('common.more_services') }}</h2>

                <div class="w-full grid grid-cols-1 lg:grid-cols-3 mt-8">
                    @foreach($neighbours as $neighbour)
                        <div class="relative p-12 flex justify-center items-center border-logo border-b-2 last:border-b-0 lg:border-b-0 lg:border-r-2 lg:last:border-r-0" data-aos="fade" data-aos-delay="{{ $loop->index * 100 }}">
                            <div class="absolute top-2 left-2 opacity-50 z-10" aria-hidden="true">
                                {{-- Same letter with the picture inside as in parts/competences.blade.php, loaded shortly before it scrolls into view. --}}
                                <span x-data x-intersect.once.margin.300px="$el.style.backgroundImage = @js('url('.$neighbour->getFirstMediaUrl('titleimage', 'thumb').')')" class="text-8xl font-logo text-transparent bg-clip-text bg-center bg-logo-200">{{ \Illuminate\Support\Str::limit($neighbour->name, 1, '') }}</span>
                            </div>

                            <div class="z-20 w-full">
                                <h3 class="font-bold line-clamp-1">{{ $neighbour->name }}</h3>
                                <p class="!text-sm line-clamp-5">{{ $neighbour->description }}</p>

                                <a href="{{ route(strtolower($neighbour->company->name).'.leistung', ['competence' => $neighbour]) }}" class="mt-4 py-2 text-right w-full block">{{ __('common.read_more') }}<span class="sr-only">: {{ $neighbour->name }}</span></a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="mt-12 flex justify-center clear-both">
            @php
                $company = strtolower($competence->company->value);
            @endphp
            <x-button href="{{ route( $company == 'makler' ? 'immobilien.leistungen' : $company . '.leistungen' ) }}" wire:navigate data-aos="fade-up" data-aos-delay="500">{{ __('common.all_services') }}</x-button>
        </div>
    </div>
</x-section>
