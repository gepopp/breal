<div>

    {{-- ============================================ --}}
    {{-- HERO: the group --}}
    {{-- ============================================ --}}
    <div class="bg-logo-500 text-white">
        <x-section class="!py-20 md:!py-32">
            <div class="flex flex-col items-center text-center max-w-3xl mx-auto">
                <img src="{{ asset('logos/bereal_immobilien_white.svg') }}" alt="" class="h-12 md:h-16 mb-10" width="320" height="64">

                {{-- The tagged heading lays out its line as a flex row: centred here like the rest of the hero. --}}
                <div class="[&_h1]:justify-center">
                    <x-headings :tag-is-heading="true" :ondark="true" :animate="false" class="!font-light !text-lg md:!text-2xl text-logo-50">
                        <x-slot name="tag">real</x-slot>
                        {{ \App\Services\TextDrafts::text('gruppe.lead') ?? __('gruppe.hero.lead') }}
                    </x-headings>
                </div>

                <p class="mt-6 text-base xl:text-lg font-light text-logo-50 max-w-2xl">
                    {{ __('gruppe.hero.text') }}
                </p>

                <ul class="mt-10 flex flex-wrap justify-center gap-3" aria-label="{{ __('gruppe.companies.heading') }}">
                    @foreach($companies as $company)
                        <li>
                            <a href="#{{ $company['key'] }}" class="inline-flex items-center gap-2 rounded-full border border-white/40 px-4 py-2 text-sm hover:bg-white hover:text-logo-500 transition-colors">
                                {{ $company['name'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </x-section>
    </div>

    {{-- ============================================ --}}
    {{-- THE THREE COMPANIES --}}
    {{-- ============================================ --}}
    <x-section class="!py-16 md:!py-28">
        <div class="max-w-2xl mx-auto mb-12 md:mb-16 flex flex-col items-center text-center">
            <x-headings :level="2" class="text-center">
                <x-slot name="tag">three</x-slot>
                {{ __('gruppe.companies.heading') }}
            </x-headings>
            <p class="text-base xl:text-lg font-light mt-2">
                {{ __('gruppe.companies.intro') }}
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            @foreach($companies as $company)
                @php
                    $accent = match ($company['accent']) {
                        'makler' => ['bar' => 'bg-makler-500', 'text' => 'text-makler-600 dark:text-makler-300', 'ring' => 'hover:ring-makler-500'],
                        'technik' => ['bar' => 'bg-technik-700', 'text' => 'text-technik-700 dark:text-technik-400', 'ring' => 'hover:ring-technik-700'],
                        default => ['bar' => 'bg-logo-500 dark:bg-logo-300', 'text' => 'text-logo-500 dark:text-logo-300', 'ring' => 'hover:ring-logo-500'],
                    };
                @endphp
                <article id="{{ $company['key'] }}" aria-labelledby="{{ $company['key'] }}-heading"
                         class="group relative scroll-mt-28 flex flex-col overflow-hidden rounded-2xl bg-white dark:bg-logo-900 shadow-sm ring-1 ring-black/5 dark:ring-white/10 hover:shadow-xl hover:ring-2 {{ $accent['ring'] }} transition"
                         data-aos="fade-up" data-aos-delay="{{ $loop->index * 150 }}">
                    <div class="h-1.5 {{ $accent['bar'] }}"></div>

                    <div class="aspect-[4/3] overflow-hidden bg-logo-50 dark:bg-logo-800">
                        @if($company['image'])
                            <x-media-image :media="$company['image']" sizes="(min-width: 1024px) 33vw, 100vw" alt="{{ $company['image_alt'] }}"
                                           class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"/>
                        @else
                            <div class="h-full w-full flex items-center justify-center p-12">
                                <img src="{{ asset($company['logo']) }}" alt="" class="max-h-20 w-auto dark:invert">
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-1 flex-col p-6 md:p-8">
                        <p class="text-xs uppercase tracking-widest font-medium {{ $accent['text'] }}">
                            {{ __('gruppe.company.'.$company['key'].'.label') }}
                        </p>
                        <h3 id="{{ $company['key'] }}-heading" class="mt-2 text-2xl font-bold">
                            {{ $company['name'] }}
                        </h3>
                        <p class="mt-3 text-sm md:text-base font-light">
                            {{ __('gruppe.company.'.$company['key'].'.text') }}
                        </p>

                        <ul class="mt-5 space-y-2 text-sm flex-1">
                            @foreach(__('gruppe.company.'.$company['key'].'.points') as $point)
                                <li class="flex items-start gap-2">
                                    <svg class="size-5 shrink-0 {{ $accent['text'] }}" fill="none" stroke-width="2" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"></path></svg>
                                    <span>{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <a href="{{ $company['route'] }}" class="mt-8 inline-flex items-center gap-2 font-medium whitespace-nowrap {{ $accent['text'] }} after:absolute after:inset-0">
                            {{ __('gruppe.company.link', ['name' => $company['name']]) }}
                            <svg class="size-5 transition-transform group-hover:translate-x-1" fill="none" stroke-width="2" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"></path></svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </x-section>

    {{-- ============================================ --}}
    {{-- ONE GROUP: why together --}}
    {{-- ============================================ --}}
    <x-section class="bg-logo-500/5 dark:bg-logo-500/10 !py-16 md:!py-28">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-24 items-start">
            <div>
                <x-headings :level="2">
                    <x-slot name="tag">together</x-slot>
                    {{ __('gruppe.together.heading') }}
                </x-headings>
                <p class="text-base xl:text-lg font-light mt-2">
                    {{ __('gruppe.together.text') }}
                </p>
            </div>

            <dl class="grid grid-cols-1 gap-6">
                @foreach(__('gruppe.together.points') as $point)
                    <div class="rounded-xl bg-white dark:bg-logo-950 p-6 shadow-sm" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <dt class="font-bold">{{ $point['title'] }}</dt>
                        <dd class="mt-1 text-sm font-light">{{ $point['text'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </x-section>

    {{-- ============================================ --}}
    {{-- WHO WE ARE: values and history, edited in the settings of the Hausverwaltung --}}
    {{-- ============================================ --}}
    <livewire:parts.about/>

    <livewire:parts.timeline/>

    {{-- ============================================ --}}
    {{-- THE COMPANIES BY THEIR REGISTERED NAMES --}}
    {{-- ============================================ --}}
    <x-section class="!py-16 md:!py-24">
        <h2 class="text-xl font-bold">{{ __('gruppe.legal.heading') }}</h2>
        <p class="mt-2 text-sm font-light max-w-2xl">{{ __('gruppe.legal.text') }}</p>

        <div class="mt-8 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-logo-500/20 dark:border-white/20">
                    <tr>
                        <th scope="col" class="py-3 pr-6 font-medium">{{ __('gruppe.legal.short_name') }}</th>
                        <th scope="col" class="py-3 pr-6 font-medium">{{ __('gruppe.legal.legal_name') }}</th>
                        <th scope="col" class="py-3 font-medium">{{ __('gruppe.legal.firmenbuch') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($companies as $company)
                        <tr class="border-b border-logo-500/10 dark:border-white/10">
                            <th scope="row" class="py-3 pr-6 font-medium"><a href="{{ $company['route'] }}" class="underline underline-offset-4 hover:no-underline">{{ $company['name'] }}</a></th>
                            <td class="py-3 pr-6 font-light">{{ $company['legal_name'] }}</td>
                            <td class="py-3 font-light whitespace-nowrap">{{ $company['firmenbuch'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-12 flex flex-col sm:flex-row gap-6 sm:items-center sm:justify-between rounded-2xl bg-logo-500 text-white p-8">
            <div>
                <p class="font-bold">{{ config('company.group.name') }}</p>
                <p class="text-sm font-light text-logo-50">{{ \App\Services\CompanyInfo::address() }}</p>
            </div>
            <a href="{{ \App\Services\CompanyInfo::phoneUri() }}" class="text-lg font-medium hover:underline underline-offset-4">
                {{ \App\Services\CompanyInfo::phone() }}
            </a>
        </div>
    </x-section>
</div>
