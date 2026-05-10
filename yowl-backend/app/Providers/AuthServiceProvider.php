<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->registerPolicies();

        // Define Gates for role-based permissions
        Gate::define('manage-comments', function (User $user) {
            return in_array($user->role, ['admin', 'moderator']);
        });

        Gate::define('manage-users', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('moderate-content', function (User $user) {
            return in_array($user->role, ['admin', 'moderator']);
        });

        VerifyEmail::toMailUsing(function ($notifiable, string $url) {
            /**
             * https://backendurl.local/api/verify-email/20/6918f05cc8925549c526f3d1076bfaa59fed1657?expires=1736725240&signature=f51b833ddaed57589228a44716ca76b393485b11fb83a499d9d862c96b7a8714
             * to redirect to
             * https://frontendurl.local/signup/email-verification/verify?id=31&hash=820bb4475714d925fb4300bab1ce9bff6be80471?expires=1736730601&signature=8e2e31124b461b8cf22d48e94f237ac63012a5edb15ab3b5b12a5eb6c06e934b
             *
             * Note:
             * check `AuthServiceProvider` method `boot` having `VerifyEmail::toMailUsing(function (object $notifiable, string $url) {...`
             * where we'll change the actual laravel url action link with frontend.
             * and from frontend you need to pick `id, hash, expiry and signature` from query string and hit `http://backendurl.local/api/verify-email/{id}/{hash}?expires=zzZZz&signature=zzZzzz`
             * NOTE: once you'll hit the signup you'll get the `token` as well in response along with user object so, make
             * sure pass that token once you hit the backend `http://backendurl.local/api/verify-email/{id}/{hash}?expires=zzZZz&signature=zzZzzz`
             *
             * Explain:
             * // in email you will received email like
             * // `https://frontendurl.com/signup/email-verification/verify?id=31&hash=820bb4475714d925fb4300bab1ce9bff6be80471&expires=1736730601&signature=8e2e31124b461b8cf22d48e94f237ac63012a5edb15ab3b5b12a5eb6c06e934b`
             * // extract the values like id,hash,expiry,signature and hit url of laravel api
             * //
             * // url format: `http://backendurl.local/api/verify-email/{id}/{hash}?expires={expires}&signature={signature}`
             * // `http://backendurl.pk/api/verify-email/11/279875142cc2d5cde3549e493f0c0e1c45c5281b?expires=1736723592&signature=fed390367d49af874290c1cb26e91bc20c585d22ed9ec47e032bd17b5f301f51`
             * // where
             * // - id: `11`
             * // - `hash`: 279875142cc2d5cde3549e493f0c0e1c45c5281b
             * // - 'expires': 1736723592
             * // - 'signature': fed390367d49af874290c1cb26e91bc20c585d22ed9ec47e032bd17b5f301f51
             * //
             */
            $parsedUrl = parse_url($url);
            $pathSegments = explode('/', trim($parsedUrl['path'], '/'));
            if (count($pathSegments) < 3) {
                throw new \Exception('Invalid URL structure. Expected at least 3 segments.');
            }

            $id = $pathSegments[2];
            $hash = $pathSegments[3];

            parse_str($parsedUrl['query'], $queryParams);
            if (!isset($queryParams['signature'])) {
                throw new \Exception('Missing signature parameter in URL.');
            }

            $frontendUrl = config('app.frontend_url') . '/signup/email-verification/verify?' . http_build_query([
                    'id' => $id,
                    'hash' => $hash,
                    'expires' => $queryParams['expires'],
                    'signature' => $queryParams['signature'],
                ]);

            return (new MailMessage)
                ->subject('Verify Email Address')
                ->line('Click the button below to verify your email address.')
                ->action('Verify Email Address', $frontendUrl);
        });
    }
}
