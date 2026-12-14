<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
use Laravel\Fortify\Contracts\LogoutResponse as LogoutResponseContract;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Fortify::updateUserPasswordsUsing(\App\Actions\Fortify\UpdateUserPassword::class);

        RateLimiter::for("login", function (Request $request) {
            $username = (string) $request->username;

            return Limit::perMinute(5)->by($username . $request->ip());
        });

        // Login hanya untuk akun aktif, memakai username.
        Fortify::authenticateUsing(function (Request $request) {
            $user = User::where("username", $request->username)->first();

            if ($user && $user->is_active && Hash::check($request->password, $user->password)) {
                return $user;
            }
        });

        // login
        Fortify::loginView(function () {
            return Inertia::render("Auth/Login");
        });

        // logout
        $this->app->singleton(
            LogoutResponseContract::class,
            \App\Http\Responses\LogoutResponse::class,
        );
    }
}
