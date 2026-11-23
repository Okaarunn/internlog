<?php

namespace App\Providers;

use App\Models\PermissionRequest;
use App\Support\Capabilities;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\URL;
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
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useTailwind();

        /*
         * A directive pair rather than Blade::if, because the closing marker
         * @end_can_do keeps nested blocks readable and impossible to pair with
         * the wrong @endif.
         */
        Blade::directive('can_do', function (string $expression) {
            return "<?php if (auth('admins')->user()?->can_do({$expression})): ?>";
        });

        Blade::directive('end_can_do', function () {
            return '<?php endif; ?>';
        });

        // get total status pending in permission for admin views only
        view()->composer(['admin.*', 'components.sidebar'], function ($view) {
            $admin = Auth::guard('admins')->user();

            $pendingCount = $admin && $admin->can_do(Capabilities::PERMISSION_VIEW)
                ? PermissionRequest::where('status', 'pending')->count()
                : 0;

            $view->with('permissionPendingCount', $pendingCount);
        });

        if (config('app.env') === 'production' || config('app.env') === 'staging') {
            URL::forceScheme('https');
        }
    }
}
