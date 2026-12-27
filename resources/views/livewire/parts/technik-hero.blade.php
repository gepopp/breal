<div @class([
        "mx-auto grid grid-cols-1 md:grid-cols-2 relative w-full"
])>
    <div x-data="imageTextHeight"
         x-ref="textCol"
            @class(['flex justify-center xl:justify-start xl:ml-24 items-center md:min-h-[70vh] mt-12 md:mt-0'])>
        <div @class(['md:max-w-sm lg:max-w-lg lg:my-48 px-4'])>
            <x-headings :tag-is-heading="! \App\Services\TextDrafts::active()" :level="\App\Services\TextDrafts::active() ? 1 : null">
                <x-slot name="tag">{{ $settings->hero_header }}</x-slot>
                {!! $settings->hero_subheader !!}
            </x-headings>
            <div class="prose">
                {!! $settings->hero_introtext !!}
            </div>
        </div>
    </div>
    @php
        // On a phone the image sits above the text: reserve its height in advance, otherwise the text jumps down
        // when the (still loading) image arrives.
        $firstImage = $media instanceof \Illuminate\Support\Collection ? $media->first() : $media;
        $firstSize = $firstImage ? \App\Services\MediaImage::attributes($firstImage) : null;
    @endphp
    <div @class(['order-first relative overflow-hidden font-logo', 'max-md:[aspect-ratio:var(--hero-ratio)]' => $firstSize && $firstSize['width']])
         @if($firstSize && $firstSize['width']) style="--hero-ratio: {{ $firstSize['width'] }} / {{ $firstSize['height'] }}" @endif>

        @if($media?->count() == 1)
            @php
                $media = $media->first();
            @endphp
            <x-media-image :describe="true" :media="$media" sizes="(min-width: 768px) 50vw, 100vw" :priority="true" alt="{{ $settings->hero_image_alt }}" class="h-full w-auto object-cover"/>

        @elseif($media?->count() > 1)

            <div x-ref="swiper" class="swiper swiperSolo min-h-full">
                <div x-ref="wrapper" class="swiper-wrapper min-h-full flex-1">
                    @foreach($media as $image)
                        <div class="swiper-slide min-h-full">
                            <x-media-image :describe="true" :media="$image" sizes="(min-width: 768px) 50vw, 100vw" :priority="$loop->first" alt="{{ $settings->hero_image_alt }}" class="h-full w-auto object-cover"/>
                        </div>
                    @endforeach
                </div>
            </div>
            <script>
    onSwiper(() => {
                const swiperSolo = new Swiper('.swiperSolo', {
                    // Optional parameters
                    loop: true,
                    slidesPerView: 1,
                    speed: 800,
                    autoplay: {
                        delay: 2500
                    }
                });
    });
</script>
        @endif

        <div class="absolute bottom-0 right-0 w-ful h-full hidden md:block flex justify-end">
            <svg @class(['text-white dark:text-logo-950 h-full w-auto ml-auto -mr-px z-[9999] relative']) fill="currentColor" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 85.3 501">
                <polygon class="st0" points="0 0 85.3 0 85.3 501 85.3 501 0 0"/>
            </svg>
        </div>
    </div>
</div>

@script
<script>
    Alpine.data('imageTextHeight', () => ({
        init() {
            if (window.innerWidth > 767 && this.$refs.wrapper) {
                const height = this.$refs.textCol.clientHeight;
                this.$refs.wrapper.style.height = `${height}px`;
                setTimeout(() => this.$dispatch('setheight', height), 500);
            }

            window.addEventListener('resize', () => {
                if (window.innerWidth > 767 && this.$refs.wrapper) {
                    const height = this.$refs.textCol.clientHeight;
                    this.$refs.wrapper.style.height = `${height}px`;
                    setTimeout(() => this.$dispatch('setheight', height), 500);
                }
            });
        }
    }));
</script>
@endscript
