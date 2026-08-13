<?php

declare(strict_types=1);

namespace Crmleaf\Payroll\Tools\LeaveEncashmentCalculator;

use Crmleaf\Payroll\Calculators\LeaveEncashmentCalculator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Leave Encashment Calculator with a Laravel application.
 *
 * Everything this provider adds is either inert or off by default: the
 * calculator binding, one Blade component and a set of publishable paths. The
 * HTTP route is opt-in through `config('leave-encashment-calculator.route.enabled')`, because a
 * package that installs a public URL into your application without being asked
 * is a package that has made a routing decision on your behalf.
 */
final class LeaveEncashmentCalculatorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/leave-encashment-calculator.php', 'leave-encashment-calculator');

        // A singleton because the calculator is stateless and its rate
        // repository parses the statutory tables once per process.
        $this->app->singleton(LeaveEncashmentCalculator::class, static fn (): LeaveEncashmentCalculator => new LeaveEncashmentCalculator());
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'leave-encashment-calculator');

        // One component per tool: resources/views/components/leave-encashment-calculator.blade.php,
        // written as <x-crmleaf::leave-encashment-calculator />. Every tool registers the same
        // 'crmleaf' prefix, so fifteen independently installed packages share one
        // component namespace instead of contributing fifteen aliases.
        Blade::anonymousComponentPath(__DIR__.'/../resources/views/components', 'crmleaf');

        if ($this->routeEnabled()) {
            $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        }

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/leave-encashment-calculator.php' => config_path('leave-encashment-calculator.php'),
            ], 'leave-encashment-calculator-config');

            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/leave-encashment-calculator'),
            ], 'leave-encashment-calculator-views');

            $this->publishes([
                __DIR__.'/../resources/assets' => public_path('vendor/leave-encashment-calculator'),
            ], 'leave-encashment-calculator-assets');
        }
    }

    /**
     * @return array<int, string>
     */
    public function provides(): array
    {
        return [
            LeaveEncashmentCalculator::class,
        ];
    }

    private function routeEnabled(): bool
    {
        /** @var \Illuminate\Contracts\Config\Repository $config */
        $config = $this->app->make('config');

        return (bool) $config->get('leave-encashment-calculator.route.enabled', false);
    }
}
