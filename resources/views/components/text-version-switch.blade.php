@use('App\Services\TextDrafts')
{{-- Review with the client: switches between the current and the proposed texts of a page (config/drafts.php). --}}
@if(TextDrafts::onCurrentPage())
    <div role="group" aria-label="{{ __('drafts.switch.label') }}" data-text-version-switch
         class="flex items-center rounded-full border border-white/40 text-xs font-bold">
        @foreach([TextDrafts::CURRENT, TextDrafts::PROPOSED] as $version)
            @php($selected = TextDrafts::active() === ($version === TextDrafts::PROPOSED))
            <a href="{{ app(\App\Services\LocaleUrls::class)->current() }}?{{ TextDrafts::PARAMETER }}={{ $version }}"
               @if($selected) aria-current="true" @endif
               @class(['rounded-full px-3 py-1 whitespace-nowrap', 'bg-white text-logo-950' => $selected, 'text-white' => ! $selected])>{{ __('drafts.switch.'.$version) }}</a>
        @endforeach
    </div>
@endif
