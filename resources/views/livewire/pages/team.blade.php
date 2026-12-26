<x-section>
    <section class="text-logo-950">
        <div class="max-w-md w-full">
            <x-headings level="1">
                <x-slot name="tag">{{ $pagesSettings->team_header }}</x-slot>
                {{ $pagesSettings->team_subheader }}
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

    <livewire:contact-departments :withIntro="false" :company="null"/>
</x-section>
