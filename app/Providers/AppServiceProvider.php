<?php

namespace App\Providers;

use App\Models\ContactRequest;
use App\Models\User;
use App\Services\EditorStyles;
use App\Services\LocaleUrls;
use App\Services\PreloadedImages;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Http\Request;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Routing\Events\RouteMatched;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Route as RouteFacade;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Opcodes\LogViewer\Facades\LogViewer;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(PreloadedImages::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::unguard();

        Livewire::setUpdateRoute(function ($handle, $updatePath = '/livewire/update') {
            return RouteFacade::post($updatePath, $handle)
                ->middleware(['web', 'throttle:300,1']);
        });

        if ($this->app->runningInConsole()) {
            self::raiseMemoryLimit((string) config('queue.worker_memory_limit'));
        }

        // Registered after Livewire's own listener, so the editor stylesheet it inserts is already in the page.
        Event::listen(RequestHandled::class, [EditorStyles::class, 'defer']);

        // The cookie consent routes run without the web middleware and set the consent cookie unencrypted;
        // if the pages tried to decrypt it, it would be dropped and the banner would return on every page.
        // Read from the config (not env()), so it also works with a cached configuration.
        EncryptCookies::except(config('cookieconsent.cookie.name'));

        // The download links in the mails: the browser saves an upload under the name the visitor gave it. Set only when
        // such a link is opened, so that other requests do not create the disk.
        Event::listen(RouteMatched::class, function (RouteMatched $event): void {
            if ($event->route->getName() !== 'storage.'.ContactRequest::UPLOAD_DISK) {
                return;
            }

            $disk = Storage::disk(ContactRequest::UPLOAD_DISK);

            $disk->serveUsing(function (Request $request, string $path, array $headers) use ($disk): StreamedResponse {
                $upload = Media::query()
                    ->where('disk', ContactRequest::UPLOAD_DISK)
                    ->where('file_name', basename($path))
                    ->find((int) dirname($path));

                return $disk->response($path, $upload ? ContactRequest::uploadName($upload) : null, $headers);
            });
        });

        URL::formatPathUsing(function (string $path, ?Route $route): string {
            return LocaleUrls::isLocalizedRoute($route)
                ? LocaleUrls::prefixPath($path, app()->getLocale())
                : $path;
        });

        Gate::define('viewLogViewer', fn (?User $user): bool => (bool) $user?->admin);

        /*
                * Remote-Host-Auth für den Log-Viewer: Eine zentrale Log-Viewer-Instanz
                * ruft unsere /log-viewer/api-Routen ohne Session auf und schickt nur
                * einen Bearer-Token. Der viewLogViewer-Gate greift dann nicht (kein
                * eingeloggter User → 403). Diese Auth-Callback hat Vorrang vor dem Gate
                * und akzeptiert zuerst den geteilten Token, sonst den Browser-Admin.
                */
        LogViewer::auth(function (Request $request): bool {
            $expectedToken = config('log-viewer.remote_access_token');
            $providedToken = $request->bearerToken();

            if (filled($expectedToken) && filled($providedToken) && hash_equals($expectedToken, $providedToken)) {
                return true;
            }

            return (bool) $request->user()?->admin;
        });

        Queue::failing(function (JobFailed $event) {
            Log::error('Queue job failed', [
                'connection' => $event->connectionName,
                'queue' => $event->job->getQueue(),
                'job' => $event->job->resolveName(),
                'attempts' => $event->job->attempts(),
                'exception' => $event->exception->getMessage(),
                'exception_class' => $event->exception::class,
            ]);
        });
    }

    /**
     * Raises the PHP memory limit for console processes (queue worker, scheduler, artisan) to at least $wanted.
     * The CLI uses the global php.ini (128M on the server), which is too small for converting the 6000 px originals;
     * a higher limit is never lowered.
     */
    public static function raiseMemoryLimit(string $wanted): void
    {
        $wantedBytes = self::bytesFromIni($wanted);
        $currentBytes = self::bytesFromIni((string) ini_get('memory_limit'));

        if ($wantedBytes > 0 && $currentBytes >= 0 && $currentBytes < $wantedBytes) {
            ini_set('memory_limit', $wanted);
        }
    }

    /**
     * Converts a php.ini size such as "128M" or "1G" to bytes; "-1" (unlimited) stays -1, empty or invalid gives 0.
     */
    private static function bytesFromIni(string $value): int
    {
        $value = trim($value);

        if ($value === '-1') {
            return -1;
        }

        if (! preg_match('/^(\d+)\s*([KMG]?)$/i', $value, $matches)) {
            return 0;
        }

        return (int) $matches[1] * match (strtoupper($matches[2])) {
            'K' => 1024,
            'M' => 1024 ** 2,
            'G' => 1024 ** 3,
            default => 1,
        };
    }
}
