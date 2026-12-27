<x-section>
    <article>
        <x-headings level="1">
            <x-slot name="tag">informed</x-slot>
            {{ $post->title }}
        </x-headings>

        <ul aria-label="{{ __('blog.tags') }}" class="flex flex-wrap gap-3 mt-4">
            @foreach($post->tagList() as $tag)
                <li>
                    <a href="{{ route('blog', ['tag' => $tag->value]) }}" class="block px-3 py-1 rounded border border-logo-900 dark:border-logo-50 text-sm lowercase hover:underline">{{ $tag->getLabel() }}</a>
                </li>
            @endforeach
        </ul>

        <div class="w-full md:w-3/4 prose mt-12">
            {!! $post->body !!}
        </div>
    </article>

    @if($links !== [])
        <nav aria-labelledby="blog-related" class="mt-12">
            <h2 id="blog-related" class="text-xl font-bold text-logo-500 dark:text-white">{{ __('blog.related') }}</h2>
            <ul class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
                @foreach($links as $link)
                    <li class="relative border border-logo-900 dark:border-logo-50 p-6">
                        <p class="!text-sm">{{ $link['type'] }}</p>
                        <a href="{{ $link['url'] }}" class="font-bold hover:underline after:absolute after:inset-0">{{ $link['title'] }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>
    @endif

    <div class="mt-12 flex justify-center">
        <x-button href="{{ route('blog') }}">{{ __('blog.all_entries') }}</x-button>
    </div>
</x-section>
