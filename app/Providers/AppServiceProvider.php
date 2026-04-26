<?php

namespace App\Providers;

use App\Helpers\PermissionHelper;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Blade::directive('canmodule', function (string $expression): string {
            return "<?php if(auth()->check() && \\App\\Helpers\\PermissionHelper::can("
                . "auth()->user()->personal?->rol_clave ?? '', {$expression}"
                . ")): ?>";
        });

        Blade::directive('endcanmodule', function (): string {
            return '<?php endif; ?>';
        });
    }
}
