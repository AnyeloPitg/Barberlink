<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {

        Paginator::useBootstrapFive();
          Carbon::setLocale('es');
        // Construye el enlace ABSOLUTO manualmente (no depende de route() ni del request)
        ResetPassword::createUrlUsing(function ($user, string $token) {
            $base = rtrim(config('app.url'), '/');

            return $base . '/reset-password/' . $token . '?email=' . urlencode($user->email);
        });

        // Correo con marca BARBERLINK
        ResetPassword::toMailUsing(function (object $notifiable, string $url) {
            return (new MailMessage)
                ->subject('BARBERLINK | Recupera tu contraseña')
                ->greeting('¡Hola, ' . ($notifiable->nombre ?? 'cliente') . '!')
                ->line('Recibimos una solicitud para restablecer tu contraseña.')
                ->action('Restablecer contraseña', $url)
                ->line('El enlace expira en 60 minutos. Si no fuiste tú, ignora este correo.');
        });
    }
}