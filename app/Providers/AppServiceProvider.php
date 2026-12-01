<?php

namespace App\Providers;

use App\Models\DeviceToken;
use App\Models\Driver;
use App\Models\JobRole;
use App\Models\Menu;
use App\Models\Permission;
use App\Models\RecurringTransportTemplate;
use App\Models\Role;
use App\Models\TransportRequest;
use App\Models\Unit;
use App\Models\User;
use App\Models\Vehicle;
use App\Observers\AuditObserver;
use App\Services\AuditLogger;
use App\Support\AclCache;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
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
        // Di luar local, semua URL yang dihasilkan Laravel (asset, route, url)
        // dipaksa HTTPS agar tidak memicu mixed content di browser.
        if (config('app.env') !== 'local') {
            URL::forceScheme('https');
        }

        Paginator::useBootstrapFive();

        // Komponen layout di resources/views/layouts/ dapat dipanggil
        // sebagai <x-layouts.app>, <x-layouts.guest>, <x-layouts.login>.
        \Illuminate\Support\Facades\Blade::anonymousComponentPath(resource_path('views/layouts'));

        // Semua permission dari database dipakai sebagai Gate ability.
        Gate::before(function (?User $user, string $ability) {
            if (! $user) {
                return null;
            }

            if ($user->isSuperAdmin()) {
                return true;
            }

            return $user->hasPermission($ability) ? true : null;
        });

        // Invalidasi cache ACL saat role/permission/menu berubah.
        foreach ([Role::class, Permission::class, Menu::class] as $model) {
            $model::saved(fn () => AclCache::flush());
            $model::deleted(fn () => AclCache::flush());
        }

        $this->registerAuditObservers();
        $this->registerAuditAuthEvents();
    }

    private function registerAuditObservers(): void
    {
        $models = [
            User::class,
            TransportRequest::class,
            Role::class,
            Permission::class,
            Menu::class,
            DeviceToken::class,
            Driver::class,
            Vehicle::class,
            Unit::class,
            JobRole::class,
            RecurringTransportTemplate::class,
            DatabaseNotification::class,
        ];

        foreach ($models as $model) {
            $model::observe(AuditObserver::class);
        }
    }

    private function registerAuditAuthEvents(): void
    {
        Event::listen(Login::class, function (Login $event): void {
            $user = $event->user instanceof User ? $event->user : null;
            AuditLogger::log(
                event: 'auth.login',
                description: 'Login berhasil'.($user ? ": {$user->username}" : ''),
                auditable: $user,
                metadata: ['guard' => $event->guard],
                actor: $user,
            );
        });

        Event::listen(Logout::class, function (Logout $event): void {
            $user = $event->user instanceof User ? $event->user : null;
            AuditLogger::log(
                event: 'auth.logout',
                description: 'Logout'.($user ? ": {$user->username}" : ''),
                auditable: $user,
                metadata: ['guard' => $event->guard],
                actor: $user,
            );
        });

        Event::listen(Failed::class, function (Failed $event): void {
            AuditLogger::log(
                event: 'auth.failed',
                description: 'Login gagal: '.($event->credentials['username'] ?? $event->credentials['email'] ?? 'unknown'),
                metadata: [
                    'guard' => $event->guard,
                    'username' => $event->credentials['username'] ?? $event->credentials['email'] ?? null,
                ],
            );
        });
    }
}
