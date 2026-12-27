<?php

use App\Http\Controllers\ContactRequestController;
use App\Http\Controllers\CspReportController;
use App\Http\Controllers\LegacyObjectController;
use App\Http\Controllers\MediaProxyController;
use App\Http\Controllers\RealtyImageController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\RedirectCompetenceToItsSection;
use App\Livewire\FAQSingle;
use App\Livewire\Hausverwaltung\Leistungen;
use App\Livewire\Hausverwaltung\Service;
use App\Livewire\Landing\FacilityManagment;
use App\Livewire\Landing\RealEstate;
use App\Livewire\Landing\Technik;
use App\Livewire\Makler\Immobiliensuche;
use App\Livewire\Pages\AccessabilityDeclaration;
use App\Livewire\Pages\Blog;
use App\Livewire\Pages\BlogEntry;
use App\Livewire\Pages\Compentence;
use App\Livewire\Pages\Contact;
use App\Livewire\Pages\FAQ;
use App\Livewire\Pages\Gruppe;
use App\Livewire\Pages\Immobilie;
use App\Livewire\Pages\JobVacancy;
use App\Livewire\Pages\Policy;
use App\Livewire\Pages\Team;
use App\Livewire\Pages\Vacancies;
use App\Livewire\Sites\Imprint;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\View\Middleware\ShareErrorsFromSession;

Route::fallback(function (Request $request) {
    // An address in other letter case (/Makler) goes to its lowercase twin, if there is a page for it.
    $path = $request->getPathInfo();
    $lowercase = Str::lower($path);

    if ($path !== $lowercase && ! Route::getRoutes()->match(Request::create($lowercase, 'GET'))->isFallback) {
        return redirect()->to($request->getSchemeAndHttpHost().$lowercase.($request->getQueryString() ? '?'.$request->getQueryString() : ''), 301);
    }

    return response()->view('404', [], 404);
});

Route::group(['as' => 'hausverwaltung.', 'localized' => true], function () {
    Route::get('/verwaltung', FacilityManagment::class)->name('home');
    // The old addresses without /verwaltung redirect here (config/redirects.php, "moved").
    Route::get('/verwaltung/leistungen', Leistungen::class)->name('leistungen');
    Route::get('/verwaltung/service', Service::class)->name('service');
    Route::get('/verwaltung/leistung/{competence}', Compentence::class)->middleware(RedirectCompetenceToItsSection::class)->name('leistung');
    Route::get('/kontakt', Contact::class)->name('kontakt');
    Route::get('/faq', FAQ::class)->name('faq');
});

Route::group(['prefix' => 'makler', 'as' => 'makler.', 'localized' => true], function () {
    Route::get('/', RealEstate::class)->name('home');
    Route::get('/immobiliensuche', Immobiliensuche::class)->name('immobiliensuche');
    Route::get('/kontakt', Contact::class)->name('kontakt');
    Route::get('/faq', FAQ::class)->name('faq');
    //    Route::get('/leistungen', \App\Livewire\Hausverwaltung\Leistungen::class)->name('leistungen');
    Route::get('/leistung/{competence}', Compentence::class)->middleware(RedirectCompetenceToItsSection::class)->name('leistung');
    Route::get('immobiliensuche', App\Livewire\Pages\Immobiliensuche::class)->name('immobiliensuche');
    Route::get('immobilie/{realty}', Immobilie::class)->name('immobilie');
});

Route::group(['prefix' => 'technik', 'as' => 'technik.', 'localized' => true], function () {
    Route::get('/', Technik::class)->name('home');
    Route::get('/kontakt', Contact::class)->name('kontakt');
    Route::get('/faq', FAQ::class)->name('faq');
    Route::get('/leistungen', Leistungen::class)->name('leistungen');
    Route::get('/leistung/{competence}', Compentence::class)->middleware(RedirectCompetenceToItsSection::class)->name('leistung');
});

Route::group(['localized' => true], function () {

    // One page each for the whole group; the old addresses under /makler and /technik redirect here (config/redirects.php).
    Route::get('/karriere', Vacancies::class)->name('karriere');
    Route::get('/team', Team::class)->name('team');

    // Old address of the services: always answered with a redirect to the section of the service (404/410 if there is none).
    Route::get('/leistung/{competence}', Compentence::class)->middleware(RedirectCompetenceToItsSection::class)->name('leistung.old');

    Route::get('/faq/{slug}', FAQSingle::class)->name('faq.single');
    Route::get('/blog', Blog::class)->name('blog');
    Route::get('/blog/{slug}', BlogEntry::class)->name('blog.entry');
    Route::get('/stellenanzeige/{JobVacancy}', JobVacancy::class)->name('stellenanzeige');
    Route::get('/objekt/{number}', LegacyObjectController::class)->whereNumber('number')->name('objekt');

    // The start page: the group with its three companies.
    Route::get('/', Gruppe::class)->name('gruppe');

    Route::get('impressum', Imprint::class)->name('impressum');
    Route::get('barrierefreiheit', AccessabilityDeclaration::class)->name('barrierefreiheit');
    Route::get('datenschutz', Policy::class)->name('datenschutz');

    Route::livewire('unternehmensservice', 'pages.verwalterservice')->name('verwalterservice');

});

Route::view('/confirm-test', 'confirmed')->name('confirm-test');

Route::get('confirmation/{id?}/{token?}', [ContactRequestController::class, 'confirmation'])->name('confirm');
Route::get('solve/{request}/{token}', [ContactRequestController::class, 'solve'])->name('solve');

Route::get('sitemap.xml', SitemapController::class)->name('sitemap');

Route::get('media/{path}', MediaProxyController::class)->where('path', '.*')->name('media');

// Browsers post policy violations here without a session, cookie or CSRF token.
Route::post('csp-report', CspReportController::class)
    ->middleware('throttle:60,1')
    ->withoutMiddleware([PreventRequestForgery::class, StartSession::class, ShareErrorsFromSession::class, AddQueuedCookiesToResponse::class])
    ->name('csp-report');

Route::get('realty-image/{width}/{key}', RealtyImageController::class)
    ->where(['width' => '[0-9]+', 'key' => '[A-Za-z0-9_-]+\.webp'])
    ->name('realty-image');
