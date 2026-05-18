<?php

namespace App\Providers;

use App\Helpers\PermissionHelper;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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

        Blade::if('canWrite', function (): bool {
            if (! auth()->check()) {
                return false;
            }
            $rol = auth()->user()->personal?->rol_clave ?? auth()->user()->role ?? '';
            return $rol !== 'director';
        });

        Blade::directive('canmodule', function (string $expression): string {
            return "<?php if(auth()->check() && \\App\\Helpers\\PermissionHelper::can("
                . "auth()->user()->personal?->rol_clave ?? '', {$expression}"
                . ")): ?>";
        });

        Blade::directive('endcanmodule', function (): string {
            return '<?php endif; ?>';
        });


        View::composer('layouts.sidebar', function ($view) {
            $badges = [];
            $user   = auth()->user();
            if ($user && Schema::hasTable('notificaciones_acuerdo')) {
                $rolClave    = $user->personal?->rol_clave ?? '';
                $statsAccess = config("roles.roles.{$rolClave}.modules.statistics", 'none');
                $esJefe      = in_array($statsAccess, ['full', 'read']);

                if ($esJefe) {
                    $count = DB::table('notificaciones_acuerdo')
                        ->whereNull('leido_at')
                        ->where(function ($q) use ($user) {
                            $q->where('id_user', $user->id)->orWhereNull('id_user');
                        })
                        ->count();
                    if ($count > 0) {
                        $badges['ADS.AvisosPasados.index'] = $count;
                    }
                }
            }
            $view->with('sidebarBadges', $badges);
        });
    }
}
