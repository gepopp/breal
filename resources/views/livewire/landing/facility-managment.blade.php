<div>

    <livewire:parts.landing-hero/>

    <livewire:parts.competences/>

{{--    <h1 class="font-logo text-7xl font-extrabold  text-white px-8">i</h1>--}}

    @if(\App\Services\TextDrafts::active())
        {{-- Proposed texts: "How we work" replaces the long intro and "Our Promise". --}}
        <livewire:parts.image-text/>

        @include('livewire.parts.change-manager')
    @else
        @if($settings->intro_layout == 'text_image')
            <livewire:parts.image-text/>
        @endif

        @if($settings->intro_layout == 'two_columns')
            <livewire:parts.two-column-text/>
        @endif

        <livewire:parts.service-v2/>
    @endif

    <livewire:parts.references
            company="$company"
            header="{{ app()->getLocale() == 'de' ?  $settings->reference_header_de : $settings->reference_header_en}}"
            subheader="{{ app()->getLocale() == 'de' ?  $settings->reference_subheader_de : $settings->reference_subheader_en }}"
            text="{{ $settings->reference_introtext }}"
    />


    <livewire:parts.linke-in-wall/>

    <livewire:parts.contact/>
</div>
