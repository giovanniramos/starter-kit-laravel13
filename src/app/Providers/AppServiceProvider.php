<?php

declare(strict_types=1);

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        $this->configureDefaults();

        Http::macro('brasilApi', function (): PendingRequest {
            return Http::baseUrl(rtrim((string) config('services.brasilapi.base_url'), '/'))
                ->acceptJson()
                ->connectTimeout((int) config('services.brasilapi.connect_timeout', 2))
                ->timeout((int) config('services.brasilapi.timeout', 5));
        });
    }

    /**
     * Configura comportamentos padrão seguros para produção: datas imutáveis,
     * bloqueio de comandos destrutivos de banco e política de senha forte.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(app()->isProduction());

        Password::defaults(
            fn(): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
