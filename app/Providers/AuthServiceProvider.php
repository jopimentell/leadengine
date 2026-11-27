<?php

namespace App\Providers;

use App\Models\Property;
use App\Policies\PropertyPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Property::class => PropertyPolicy::class,
        // Adicione outras policies aqui se necessário
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Toda autorização negada pela Policy vai para o canal de segurança
        Gate::after(function ($user, string $ability, $result, array $arguments) {
            if ($result === false) {
                $alvo = $arguments[0] ?? null;

                Log::channel('security')->warning('Acesso negado', [
                    'user_id' => $user?->id,
                    'ability' => $ability,
                    'model' => is_object($alvo) ? class_basename($alvo) : $alvo,
                    'model_id' => is_object($alvo) ? $alvo->getKey() : null,
                    'url' => request()->fullUrl(),
                    'ip' => request()->ip(),
                ]);
            }
        });

        // Opcional: Gate para verificar limite de imóveis
        Gate::define('add-property', function ($user) {
            return $user->canAddMoreProperties();
        });

        // Opcional: Gate para acesso ao dashboard
        Gate::define('view-dashboard', function ($user) {
            return $user !== null;
        });
    }
}