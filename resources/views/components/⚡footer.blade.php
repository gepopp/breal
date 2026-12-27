<?php

use App\Enums\CompaniesEnum;
use App\Services\CompanyInfo;
use Livewire\Component;

new class extends Component
{
    public string $company = '';

    public function mount(): void
    {
        $this->company = CompaniesEnum::getByRoute();
    }

    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        return ['section' => CompanyInfo::section($this->company)];
    }
};
?>

<footer class="bg-logo pt-24 flex flex-col items-center justify-center text-white px-4">
    <div class="lg:max-w-4xl xl:max-w-6xl grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-16 w-full">
        <div>
            <a href="{{ route('gruppe') }}">
                <img src="{{ asset('be_Logo_RGB_white_400.svg') }}" alt="be real" class="h-16"/>
            </a>
            <div class="mt-12">
                <p>
                    {{ __('footer.tagline') }}
                </p>
            </div>
        </div>


        <div class="flex md:justify-center">
            <nav aria-label="{{ __('navigation.footer') }}" class="font-semibold text-white flex flex-col space-y-6">
                <a href="{{ route('hausverwaltung.home') }}" wire:navigate class="lowercase cursor-pointer font-extrabold overflow-hidden text-2xl hover:tracking-wider transition-all duration-300">
                    {{ __('navigation.property_management_short') }}
                </a>

                <a href="{{ route('makler.home') }}" wire:navigate class="lowercase cursor-pointer font-extrabold overflow-hidden text-2xl hover:tracking-wider transition-all duration-300">
                    {{ __('footer.broker') }}
                </a>

                <a href="{{ route('technik.home') }}" wire:navigate class="lowercase cursor-pointer font-extrabold overflow-hidden text-2xl hover:tracking-wider transition-all duration-300">
                    {{ __('navigation.technology_short') }}
                </a>

                <a href="{{ route('verwalterservice') }}" wire:navigate class="lowercase cursor-pointer font-extrabold overflow-hidden text-2xl hover:tracking-wider transition-all duration-300">
                    {{ __('Corporate Service') }}
                </a>

                <a href="{{ route('blog') }}" wire:navigate class="lowercase cursor-pointer font-extrabold overflow-hidden text-2xl hover:tracking-wider transition-all duration-300">
                    Blog
                </a>

            </nav>
        </div>


        <div class="flex flex-col space-y-6">
            <div>
                <p class="!mb-1 font-bold">{{ $section['name'] }}</p>
                <p class="!mb-0">{{ config('company.address.street') }}</p>
                <p class="!mb-0">{{ config('company.address.postal_code') }} {{ config('company.address.city') }}</p>
            </div>

            <dl class="grid grid-cols-[auto_1fr] gap-x-4 gap-y-1">
                <dt>{{ __('footer.phone') }}</dt>
                <dd><a href="{{ \App\Services\CompanyInfo::phoneUri() }}">{{ \App\Services\CompanyInfo::phone() }}</a></dd>
                <dt>{{ __('footer.fax') }}</dt>
                <dd>{{ \App\Services\CompanyInfo::fax() }}</dd>
                <dt>E-Mail</dt>
                <dd><a href="{{ \App\Services\CompanyInfo::mailtoUri($section['email']) }}">{{ $section['email'] }}</a></dd>
            </dl>

            @foreach(['opening' => 'footer.opening_hours', 'phone' => 'footer.phone_hours'] as $type => $label)
                <div>
                    <p class="!mb-1 font-bold">{{ __($label) }}</p>
                    <dl class="grid grid-cols-[auto_1fr] gap-x-4 gap-y-1">
                        @foreach(\App\Services\CompanyInfo::hours($type) as $days => $times)
                            <dt>{{ $days }}</dt>
                            <dd>{{ $times }}</dd>
                        @endforeach
                    </dl>
                </div>
            @endforeach
        </div>
    </div>

    <div class="border-t border-white py-4 w-full mt-16 flex justify-center">
        <div class="lg:max-w-4xl xl:max-w-6xl w-full flex flex-col lg:flex-row md:items-center justify-between text-sm">
            <p class="!text-sm !mb-0">&copy; {{ \App\Services\CompanyInfo::copyrightYears($company) }} {{ $section['legal_name'] }}</p>
            <div class="flex flex-col md:flex-row md:divide-x divide-white justify-between shrink-0 order-first lg:order-last mb-4 md:mb-0">
                <a @class(['md:px-4 py-1.5 whitespace-nowrap']) href="{{ route('datenschutz') }}" wire:navigate @class([ 'font-bold' => request()->is('datenschutz') ])>{{ __('footer.privacy') }}</a>
                <a @class(['md:px-4 py-1.5 whitespace-nowrap']) href="{{ route('barrierefreiheit') }}">{{ __('footer.accessibility') }}</a>
                <form method="post" action="{{ route('cookieconsent.reset') }}" data-cookie-action="reset" class="cookiereset md:px-4">
                    @csrf
                    <button type="submit" class="cursor-pointer text-left hover:underline py-1.5 whitespace-nowrap">{{ __('footer.cookie_settings') }}</button>
                </form>
                <a @class(['md:px-4 py-1.5 whitespace-nowrap']) href="{{ route('impressum') }}"
                   @class([ 'md:pl-4', 'font-bold' => request()->is('impressum') ])
                   wire:navigate>{{ __('footer.imprint') }}</a>
                {{-- Flux starts with the setting of the device and remembers the choice in the browser. The label names the mode the
                     button switches to; CSS picks it, so nothing flickers while the page loads. --}}
                <button type="button" x-data x-on:click="$flux.dark = ! $flux.dark" data-appearance-toggle class="cursor-pointer text-left hover:underline py-1.5 md:pl-4 whitespace-nowrap">
                    <span class="flex items-center gap-2 dark:hidden"><flux:icon.moon variant="micro"/>{{ __('footer.dark_mode') }}</span>
                    <span class="hidden dark:block"><span class="flex items-center gap-2"><flux:icon.sun variant="micro"/>{{ __('footer.light_mode') }}</span></span>
                </button>
            </div>
        </div>
    </div>
</footer>
