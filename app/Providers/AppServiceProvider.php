<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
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
        if (! $this->app->runningInConsole()) {
            @set_time_limit(120);
        }

        // shortcut: shares a fallback signing key in non-production so verification links work across teammates' local laptops; remove once deployed to a single server with one APP_KEY.
        if (! $this->app->isProduction()) {
            $this->app['url']->setKeyResolver(function (): array {
                $sharedKey = 'base64:UzlPsHVzWRRmAl8yyiJ9X/bkZsyBvKHa34pXmIL1u5g=';
                $appKey = (string) config('app.key', $sharedKey);

                return array_values(array_unique(array_filter([
                    $sharedKey,
                    $appKey,
                    ...(config('app.previous_keys') ?? []),
                ])));
            });
        }

        // Sign the relative verification path so links work across localhost and 127.0.0.1.
        VerifyEmail::createUrlUsing(function (object $notifiable): string {
            $relativeSignedUrl = URL::temporarySignedRoute(
                'verification.verify',
                now()->addMinutes((int) config('auth.verification.expire', 60)),
                [
                    'id' => $notifiable->getKey(),
                    'hash' => sha1($notifiable->getEmailForVerification()),
                ],
                absolute: false,
            );

            return rtrim(url('/'), '/').$relativeSignedUrl;
        });

        VerifyEmail::toMailUsing(function (object $notifiable, string $url): MailMessage {
            return (new MailMessage)
                ->subject('Verifikasi email akun TeamMate kamu')
                ->greeting('Halo, '.$notifiable->full_name.'!')
                ->line('Selamat! Data diri dan dokumen KTM yang kamu daftarkan di TeamMate telah diperiksa dan dinyatakan VALID oleh Admin.')
                ->line('Klik tombol di bawah ini untuk memverifikasi alamat email kamu dan langsung masuk ke Beranda TeamMate.')
                ->action('Verifikasi Email', $url)
                ->line('Tautan ini berlaku selama '.config('auth.verification.expire', 60).' menit.')
                ->line('Jika kamu tidak merasa membuat akun, abaikan email ini.')
                ->salutation('Salam, Tim Admin TeamMate');
        });
    }
}
