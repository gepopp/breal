<x-section class="bg-logo-500/5 dark:bg-logo-500/10">
    <x-headings level="2">
        <x-slot name="tag">{{ __('drafts.verwaltung.change.tag') }}</x-slot>
        {{ __('drafts.verwaltung.change.heading') }}
    </x-headings>
    <p class="text-base xl:text-lg font-light mt-2">{!! __('drafts.verwaltung.change.intro') !!}</p>

    <ol class="mt-12 grid grid-cols-1 sm:grid-cols-2 gap-6">
        @foreach(__('drafts.verwaltung.change.steps') as $step)
            <li class="flex items-start gap-4 rounded-xl bg-white dark:bg-logo-950 p-6 shadow-sm" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <span class="font-logo text-4xl leading-none text-logo-500 dark:text-white" aria-hidden="true">{{ $loop->iteration }}</span>
                <div>
                    <h3 class="font-bold">{{ $step['title'] }}</h3>
                    <p class="mt-1 text-sm font-light">{{ $step['text'] }}</p>
                </div>
            </li>
        @endforeach
    </ol>
</x-section>
