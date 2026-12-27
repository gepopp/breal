<x-section>
    <x-headings level="1">
        <x-slot name="tag">informed</x-slot>
        {{ __('blog.heading') }}
    </x-headings>

    <nav aria-label="{{ __('blog.filter') }}" class="flex flex-wrap gap-3 mt-8">
        @foreach([null, ...$tags] as $option)
            @php($active = $tag === $option?->value)
            <a href="{{ route('blog', $option ? ['tag' => $option->value] : []) }}" wire:navigate
               @if($active) aria-current="true" @endif
               @class([
                   'px-4 py-2 rounded border border-logo-900 dark:border-logo-50 font-bold lowercase',
                   'bg-logo text-white dark:bg-white dark:text-logo-950' => $active,
                   'hover:underline' => ! $active,
               ])>{{ $option?->getLabel() ?? __('blog.all') }}</a>
        @endforeach
    </nav>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-12">
        @forelse($posts as $post)
            <article class="relative flex flex-col justify-between border border-logo-900 dark:border-logo-50 p-6">
                <div>
                    <p class="!text-sm lowercase">{{ collect($post->tagList())->map->getLabel()->join(', ') }}</p>
                    <h2 class="text-lg font-bold">
                        <a href="{{ route('blog.entry', $post) }}" class="hover:underline after:absolute after:inset-0">{{ $post->title }}</a>
                    </h2>
                    <p class="!text-sm mt-4">{{ \App\Services\PageMeta::excerpt($post->body, 120) }}</p>
                </div>
                <span aria-hidden="true" class="mt-4 text-right">{{ __('common.read_more') }}</span>
            </article>
        @empty
            <p>{{ __('blog.empty') }}</p>
        @endforelse
    </div>
</x-section>
