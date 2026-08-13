<?php

declare(strict_types=1);

use Crmleaf\Payroll\Tools\LeaveEncashmentCalculator\Http\Controllers\LeaveEncashmentCalculatorController;
use Illuminate\Support\Facades\Route;

/*
 * Loaded by LeaveEncashmentCalculatorServiceProvider only when config('leave-encashment-calculator.route.enabled')
 * is true, so requiring the package never adds a URL on its own.
 */

/** @var \Illuminate\Contracts\Config\Repository $config */
$config = app('config');

Route::middleware((array) $config->get('leave-encashment-calculator.route.middleware', ['web']))
    ->prefix((string) $config->get('leave-encashment-calculator.route.prefix', 'tools'))
    ->group(static function () use ($config): void {
        Route::match(['get', 'post'], '/leave-encashment-calculator', LeaveEncashmentCalculatorController::class)
            ->name((string) $config->get('leave-encashment-calculator.route.name', 'leave-encashment-calculator'));
    });
