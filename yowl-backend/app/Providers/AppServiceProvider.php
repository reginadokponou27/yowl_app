<?php

namespace App\Providers;

use App\Events\CommentVoted;
use App\Listeners\UpdateCommentScoreListener;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Comment;
use App\Observers\CommentObserver;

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
        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            $spaUrl = config('app.frontend_url') . '/verify-email?verify_url=' . urlencode($url);
            return (new MailMessage)
                ->subject('Please check your e-mail address for YOWL.')
                ->line('Thank you for registering! Please click on the button below to verify your email address.')
                ->action('Verify your email address', $spaUrl)
                ->line('If you have not created an account, no further action is required.');
        });

        Comment::observe(CommentObserver::class);

        // Logic for password reset
        ResetPassword::createUrlUsing(function (object $user, string $token) {
            return config('app.frontend_url') . "/reset-password?token={$token}&email=" . urlencode($user->email);
        });
    }
}
