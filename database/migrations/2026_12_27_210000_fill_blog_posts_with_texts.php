<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Replaces the placeholder text of the first blog entries with the researched texts from resources/blog
 * (<slug>.<locale>.html). A text that was already edited in the admin panel is left alone.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('blog_posts')->get(['id', 'slug', 'body']) as $post) {
            $body = json_decode($post->body, true);
            $filled = $body;

            foreach (['de', 'en'] as $locale) {
                $file = resource_path("blog/{$post->slug}.{$locale}.html");

                if (str_contains($body[$locale] ?? '', 'Lorem ipsum') && is_file($file)) {
                    $filled[$locale] = trim(preg_replace('/>\s*\R\s*</', '><', file_get_contents($file)));
                }
            }

            if ($filled !== $body) {
                DB::table('blog_posts')->where('id', $post->id)->update([
                    'body' => json_encode($filled, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // The placeholder texts are not brought back.
    }
};
