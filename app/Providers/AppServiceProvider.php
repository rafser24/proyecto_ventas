<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;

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
     *
     * Configuración importante:
     * - Se define el morphMap para que Spatie Permission use 'App\Models\Usuario'
     *   como model_type en las tablas model_has_roles y model_has_permissions.
     *   Esto asegura coherencia aunque el modelo cambió de 'User' a 'Usuario'.
     */
    public function boot(): void
    {
        // MorphMap: Spatie guardará 'usuario' como model_type
        // en lugar del FQCN completo, haciendo el sistema más limpio.
        Relation::morphMap([
            'usuario' => \App\Models\Usuario::class,
        ]);
    }
}
