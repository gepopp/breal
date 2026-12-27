<x-section>

    <div class="my-12">

        <x-headings level="1">
            <x-slot name="tag">informed</x-slot>
            {!! $faq->question !!}
        </x-headings>

        @if($faq->hasMedia('*'))
            <x-media-image :media="$faq->getFirstMedia('*')" :priority="true" alt="{{ strip_tags($faq->question) }}"/>
        @endif


        @if($stand)
            <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">{{ __('faq.as_of', ['date' => $stand->format('d.m.Y')]) }}</p>
        @endif

        <div class="flex flex-col md:flex-row mt-12">
            <div class="w-full md:w-3/4 prose competence-body" data-aos="fade-up">
                {!! $answer !!}
            </div>
        </div>
    </div>

    @if($related->isNotEmpty())
        <nav class="mb-12 prose max-w-full" aria-labelledby="faq-related">
            <h2 id="faq-related" class="!text-xl">{{ __('faq.related') }}</h2>
            <ul>
                @foreach($related as $question)
                    <li><a href="{{ $question->link }}">{{ strip_tags($question->question) }}</a></li>
                @endforeach
            </ul>
            <p><a href="{{ route('hausverwaltung.faq') }}">{{ __('faq.all') }}</a></p>
        </nav>
    @endif

    {{-- The form is loaded when it is opened: on the short articles it used to be most of the page. --}}
    <details class="border-t border-logo pt-4 dark:text-white">
        <summary class="cursor-pointer text-xl font-bold text-logo dark:text-white">{{ __('faq.questions_cta') }} {{ __('faq.contact_us') }}</summary>
        <div class="mt-12">
            <livewire:contact-form lazy :subject="strip_tags($faq->question)" :company="\App\Enums\CompaniesEnum::getByRoute()"/>
        </div>
    </details>
</x-section>
