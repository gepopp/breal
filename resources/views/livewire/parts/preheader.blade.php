@php
    use Illuminate\Support\Facades\Route;
@endphp
<div @class([ "py-2 px-4 hidden md:block",
 "bg-logo-900 dark:bg-logo-950" => !Route::is('technik.*', 'makler.*'),
 "bg-technik-900 dark:bg-technik-950" => Route::is('technik.*'),
 "bg-makler-900 dark:bg-makler-950" => Route::is('makler.*'),
 ])>
    <div class="flex justify-between items-center text-white">
        <div class="flex items-center space-x-2">

                <div>
                    @if(app()->getLocale() == 'de')
                        <a href="{{ app(\App\Services\LocaleUrls::class)->forLocale('en') }}" class="font-bold uppercase" data-locale-switch>ENGLISH</a>
                    @else
                        <a href="{{ app(\App\Services\LocaleUrls::class)->forLocale('de') }}" class="font-bold uppercase" data-locale-switch>DEUTSCH</a>
                    @endif
                </div>

                <div class="w-2 h-2 bg-white rounded last:hidden"></div>



            <a href="{{ route(Route::is('makler.*') ? 'makler.kontakt' : (Route::is('technik.*') ? 'technik.kontakt' : 'hausverwaltung.kontakt')) }}" class="font-bold uppercase" target="_blank">{{ __('navigation.contact') }}</a>

            <x-text-version-switch/>
        </div>

        <div class="flex items-center">
            @if( ! Route::is('hausverwaltung.*') )
                <a href="{{ route('hausverwaltung.home') }}" class="px-4 block">
                    <img src="{{ asset('logos/bereal_immobilien_white.svg') }}" alt="be real Immobilien" class="h-5"/>
                </a>
                <div class="w-2 h-2 bg-white rounded last:hidden"></div>
            @endif

            @if( ! Route::is('makler.*') )
                <a href="{{ route('makler.home') }}" class="px-4">
                    <img src="{{ asset('logos/bereal_makler_white.svg') }}" alt="be real Makler" class="h-5"/>
                </a>
                <div class="w-2 h-2 bg-white rounded last:hidden"></div>
            @endif


            @if( ! Route::is('technik.*') )
                <a href="{{ route('technik.home') }}" class="px-4">
                    <img src="{{ asset('logos/bereal_technik_white.svg') }}" alt="be real Technik" class="h-5"/>
                </a>
                <div class="w-2 h-2 bg-white rounded last:hidden"></div>
            @endif
        </div>

    </div>
</div>
