<?php

namespace App\Providers;

use App\Models\User;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        Model::unguard();

        Scramble::configure()
            ->withDocumentTransformers(function (OpenApi $openApi) {
                $openApi->secure(SecurityScheme::http('bearer'));
            });

        Auth::viaRequest('auth-service', function (Request $request) {
            $authService = app(\App\Services\AuthService::class);

            // todo: updating of user if their profile info changes - either listening for events or just checking the values
            $user = $authService->getUser($request->bearerToken());

            if($user){
                return User::firstOrCreate([
                    'auth_id' => $user['id']
                ], $user);
            }

            return null;
        });
    }
}
