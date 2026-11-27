<?php

namespace App\Providers;

use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Monitora queries lentas (> 500ms)
        DB::listen(function ($query) {
            if ($query->time > 500) {
                Log::channel('performance')->warning('Query lenta detectada', [
                    'sql' => $query->sql,
                    'bindings' => $query->bindings,
                    'time_ms' => $query->time,
                    'connection' => $query->connectionName,
                ]);
            }
        });

        // Eventos de autenticação vão para o canal auth (nunca a senha)
        Event::listen(Login::class, fn (Login $e) => Log::channel('auth')->info('Login', [
            'user_id' => $e->user->getAuthIdentifier(), 'ip' => request()->ip(),
        ]));
        Event::listen(Failed::class, fn (Failed $e) => Log::channel('auth')->warning('Login falhou', [
            'email' => $e->credentials['email'] ?? null, 'ip' => request()->ip(),
        ]));
        Event::listen(Lockout::class, fn (Lockout $e) => Log::channel('auth')->warning('Login bloqueado por excesso de tentativas', [
            'email' => $e->request->input('email'), 'ip' => $e->request->ip(),
        ]));
        Event::listen(Logout::class, fn (Logout $e) => Log::channel('auth')->info('Logout', [
            'user_id' => $e->user?->getAuthIdentifier(), 'ip' => request()->ip(),
        ]));
        Event::listen(Registered::class, fn (Registered $e) => Log::channel('auth')->info('Cadastro', [
            'user_id' => $e->user->getAuthIdentifier(), 'ip' => request()->ip(),
        ]));
        Event::listen(PasswordReset::class, fn (PasswordReset $e) => Log::channel('auth')->info('Senha redefinida', [
            'user_id' => $e->user->getAuthIdentifier(), 'ip' => request()->ip(),
        ]));
    }
}