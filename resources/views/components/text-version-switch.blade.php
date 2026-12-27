@use('App\Services\TextDrafts')
{{-- Review with the client: switches between the current and the proposed texts of a page (config/drafts.php).
     Stays at the bottom of the screen; the reloaded page scrolls back to the section that was being read. --}}
@if(TextDrafts::onCurrentPage())
    {{-- Room below the footer, so that the switch does not cover its links at the end of the page. --}}
    <div class="bg-logo" style="height: 4.5rem"></div>
    <div class="fixed inset-x-0 bottom-4 z-50 flex justify-center pointer-events-none">
        <div role="group" aria-label="{{ __('drafts.switch.label') }}" data-text-version-switch
             class="pointer-events-auto flex items-center rounded-full border border-white/40 bg-logo-900 p-1 text-sm font-bold shadow-lg">
            @foreach([TextDrafts::CURRENT, TextDrafts::PROPOSED] as $version)
                @php($selected = TextDrafts::active() === ($version === TextDrafts::PROPOSED))
                <a href="{{ app(\App\Services\LocaleUrls::class)->current() }}?{{ TextDrafts::PARAMETER }}={{ $version }}"
                   @if($selected) aria-current="true" @endif
                   @class(['rounded-full px-4 py-2 whitespace-nowrap', 'bg-white text-logo-950' => $selected, 'text-white' => ! $selected])>{{ __('drafts.switch.'.$version) }}</a>
            @endforeach
        </div>
    </div>

    <script>
        (() => {
            const key = 'text-version-position';
            // Both versions of a page have the same number of sections, only their texts and heights differ.
            const sections = () => [...(document.querySelector('#main > *')?.children ?? [])].filter((section) => section.offsetHeight > 0);

            document.querySelector('[data-text-version-switch]').addEventListener('click', (event) => {
                const link = event.target.closest('a');

                if (!link) {
                    return;
                }

                const readingLine = window.innerHeight / 3;
                const index = sections().findLastIndex((section) => section.getBoundingClientRect().top <= readingLine);

                if (window.scrollY > 0 && index >= 0) {
                    const top = sections()[index].getBoundingClientRect().top;

                    sessionStorage.setItem(key, JSON.stringify({href: link.href, index, top}));
                }
            });

            const position = JSON.parse(sessionStorage.getItem(key) ?? 'null');
            sessionStorage.removeItem(key);

            if (position?.href !== window.location.href) {
                return;
            }

            const restore = () => {
                const section = sections()[position.index];

                if (section) {
                    // A shorter text must not end above the line the visitor was reading at.
                    const top = Math.max(position.top, window.innerHeight / 2 - section.offsetHeight);

                    window.scrollBy({top: section.getBoundingClientRect().top - Math.min(top, window.innerHeight / 3), behavior: 'instant'});
                }
            };

            // Pictures and sliders above still change the height while loading: follow until the visitor scrolls.
            const observer = new ResizeObserver(restore);
            const stop = () => observer.disconnect();

            document.addEventListener('DOMContentLoaded', () => {
                restore();
                observer.observe(document.querySelector('#main'));
            });
            window.addEventListener('load', () => setTimeout(stop, 2000));
            ['wheel', 'touchstart', 'pointerdown', 'keydown'].forEach((type) => window.addEventListener(type, stop, {once: true, passive: true}));
        })();
    </script>
@endif
