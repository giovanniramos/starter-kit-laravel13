<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Registra macros reutilizáveis de cliente HTTP para integrações externas,
     * centralizando URL base, headers JSON e timeouts em um único ponto.
     */
    public function boot(): void
    {
        Http::macro('brasilApi', function (): PendingRequest {
            return Http::baseUrl(rtrim((string) config('services.brasilapi.base_url'), '/'))
                ->acceptJson()
                ->connectTimeout((int) config('services.brasilapi.connect_timeout', 2))
                ->timeout((int) config('services.brasilapi.timeout', 5));
        });
    }
}
