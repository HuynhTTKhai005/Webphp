<?php

namespace App\Providers;

use App\Contracts\CartContract;
use App\Models\Cart;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CartContract::class, Cart::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap();

        if (request()->header('x-forwarded-proto') === 'https' || app()->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('partials.header', function ($view): void {
            /** @var CartContract $cartService */
            $cartService = app(CartContract::class);
            $cartCount = collect($cartService->items())
                ->sum(fn (array $item): int => (int) ($item['quantity'] ?? 0));

            $view->with('cartCount', $cartCount);
        });
    }
}
