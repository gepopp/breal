<x-section>
    <div @class([ 'max-w-screen w-full', 'md:max-w-sm lg:max-w-lg' => !is_array($preparedText)])>
        <x-headings level="2">
            <x-slot name="tag">{{ $settings->competence_header }}</x-slot>
            {!! $settings->competence_subheader !!}
        </x-headings>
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
    </div>

    <div class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 mt-24">
        @foreach($competences as $index => $competence)
            <div @class([
        "relative p-12 flex justify-center items-center border-logo",
        "border-b-2 last:border-b-transparent last:border-r-transparent",
        "sm:border-b-transparent" => $index > ($competences->count() - 3),
        "lg:border-b-transparent" => $index > ($competences->count() - 4),
        "sm:border-r-2" => ( $index + 1 ) % 2 !== 0,
        "lg:border-r-2" => ( $index + 1 ) % 3 !== 0,
        "lg:border-r-transparent" => ( $index + 1 ) % 3 == 0,
        ]) data-aos="fade" data-aos-delay="{{ $index * 100 }}">


                @php
                    $firstLetter = \Illuminate\Support\Str::limit($competence->name, 1, '');
                @endphp

                <div data-aos="fade-up" data-aos-delay="{{ $index * 200 }}" class="absolute top-2 left-2">
                    <div class="relative opacity-50 z-10">
                        {{-- The picture inside the letter is decorative and far below the first screen: it is only loaded shortly before the letter scrolls into view. --}}
                        <span x-data x-intersect.once.margin.300px="$el.style.backgroundImage = @js('url('.$competence->getFirstMediaUrl('titleimage', 'thumb').')')" @class(["text-8xl font-logo text-transparent bg-clip-text bg-center bg-logo-200"])>{{ $firstLetter }}</span>
                    </div>
                </div>

                <div @class(["z-20"])>
                    <h3 class="font-bold line-clamp-1">{{ $competence->name }}</h3>
                    <p class="!text-sm line-clamp-5">{{ $competence->description }}</p>

                    <a href="{{ route( strtolower($company . '.leistung'), ['competence' => $competence ] ) }}" class="mt-4 py-2 text-right w-full block">{{ __('common.read_more') }}<span class="sr-only">: {{ $competence->name }}</span></a>
                </div>

            </div>
        @endforeach
    </div>
</x-section>
