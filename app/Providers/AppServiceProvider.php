<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;
use App\Services\SiteContent;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Sanctum::ignoreMigrations();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->forceRootWhenPortStripped();

        // Header/footer/layout (+404) uchun global chrome datasi.
        View::share(app(SiteContent::class)->shared());
    }

    /**
     * Ba'zi local Apache/proks sozlamalarida (OSPanel :82) Host porti yo'qoladi —
     * PHP so'rovni 80-port deb ko'radi. APP_URL dagi host mos kelsa va unda
     * port bo'lsa, root URL ni APP_URL dan tiklaymiz (admin menyu/route havolalari
     * port bilan chiqishi uchun). Host mos kelmasa — so'rovdan olinadi.
     */
    protected function forceRootWhenPortStripped(): void
    {
        // Faqat lokal muhitda: xostingda port yo'qolmaydi, bu blok ishlamaydi.
        if (! app()->environment('local')) {
            return;
        }

        $appUrl = config('app.url');
        if (! is_string($appUrl) || $appUrl === '') {
            return;
        }

        $request = request();
        if (parse_url($appUrl, PHP_URL_HOST) !== $request->getHost()) {
            return;
        }

        $appPort = parse_url($appUrl, PHP_URL_PORT);
        $reqPort = (int) $request->getPort();
        if ($appPort && in_array($reqPort, [80, 443], true) && $reqPort !== (int) $appPort) {
            URL::forceRootUrl(rtrim($appUrl, '/'));
        }
    }
}
