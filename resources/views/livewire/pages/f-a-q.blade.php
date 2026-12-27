<x-section>
    <section @class([
        "text-logo-950" => \Illuminate\Support\Facades\Route::is('hausverwaltung.*'),
        "text-technik-950" => \Illuminate\Support\Facades\Route::is('technik.*'),
        "text-makler-950" => \Illuminate\Support\Facades\Route::is('makler.*'),
    ])>
        <div class="max-w-md w-full">
            <x-headings level="1">
                <x-slot name="tag">{{ $pagesSettings->faq_header }}</x-slot>
                {{ $pagesSettings->faq_subheader }}
            </x-headings>
        </div>
        <div class="prose max-w-full">

            @if(!is_array($preparedText))
                {!! html_entity_decode( $preparedText ) !!}
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 md:gap-12 w-full">
                    <div>{!! $preparedText['firstHalf'] !!}</div>
                    <div>{!! $preparedText['secondHalf'] !!}</div>
                </div>
            @endif
        </div>
    </section>

{{--    @php--}}
{{--        if(!in_array($locale, ['de', 'en'])){--}}
{{--            $locale = 'de';--}}
{{--        }--}}
{{--    @endphp--}}

    <section x-data="{ current: 0 }" class="mt-12">
        @foreach($faqs as $index => $faq)
            <div class="py-4 border-b border-logo">
                <h2 class="!text-lg !font-bold !text-logo !dark:text-white">
                <button type="button" class="flex w-full justify-between items-center gap-4 text-left cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-logo-500"
                        x-on:click="current = current == {{ $index }} ? -1 : {{ $index }}"
                        x-bind:aria-expanded="(current == {{ $index }}).toString()" aria-controls="faq-answer-{{ $index }}">
                <span class="dark:text-white">{{ $faq['question'] }}</span>
                    <span aria-hidden="true" class="shrink-0">
                        <template x-if="current != {{ $index }}">
                             <svg class="size-8" data-slot="icon" fill="none" stroke-width="4" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path>
                             </svg>
                        </template>
                        <template x-if="current == {{ $index }}">
                             <svg class="size-8" data-slot="icon" fill="none" stroke-width="4" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"></path>
                             </svg>
                        </template>
                    </span>
                </button>
                </h2>
                <div id="faq-answer-{{ $index }}" x-show="current == {{ $index }}" x-collapse>
                    <div class="prose">
                        {!! $faq['answer'] !!}
                    </div>
                    @if($faq['stand'])
                        <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">{{ __('faq.as_of', ['date' => $faq['stand']]) }}</p>
                    @endif
                    @if($faq['shortened'])
                        {{-- Only the short answer: the article itself is a page of its own. --}}
                        <div class="prose mt-4">
                            <a href="{{ $faq['link'] }}">{{ __('faq.read_more') }}<span class="sr-only">: {{ $faq['question'] }}</span></a>
                        </div>
                    @else
                    <div class="h-px w-full bg-logo mt-8"></div>
                    <div class="prose bg-logo p-4 text-white flex flex-col items-center justify-center">
                        <h2 class="!text-lg !font-bold !text-white">{{ __('faq.questions_cta') }}</h2>
                        <div class="max-w-xs mt-4">
                            <x-button href="{{ $faq['link'] }}" :ondark="true">{{ __('faq.contact_us') }}</x-button>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        @endforeach
    </section>
</x-section>
