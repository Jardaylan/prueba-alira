<?php

declare(strict_types=1);

namespace Notes\Infrastructure\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Notes\Application\Commands\CreateNoteCommandHandler;
use Notes\Application\Queries\GetNotesByClientQueryHandler;
use Notes\Domain\Repositories\NoteRepositoryInterface;
use Notes\Infrastructure\Repositories\EloquentNoteRepository;

final class NoteServiceProvider extends ServiceProvider
{
    /**
     * Registra los bindings del contenedor de dependencias.
     * Aquí se define qué implementación concreta se usa para cada interfaz.
     */
    public function register(): void
    {
        // Binding principal: interfaz de dominio → implementación Eloquent
        $this->app->bind(
            NoteRepositoryInterface::class,
            EloquentNoteRepository::class,
        );

        // Los handlers se resuelven automáticamente por el contenedor
        // gracias a la inyección de dependencias en sus constructores,
        // pero los declaramos explícitamente para mayor claridad.
        $this->app->bind(CreateNoteCommandHandler::class, function ($app) {
            return new CreateNoteCommandHandler(
                $app->make(NoteRepositoryInterface::class)
            );
        });

        $this->app->bind(GetNotesByClientQueryHandler::class, function ($app) {
            return new GetNotesByClientQueryHandler(
                $app->make(NoteRepositoryInterface::class)
            );
        });
    }

    /**
     * Registra las rutas del módulo bajo el prefijo /api
     * con el middleware 'api' de Laravel.
     */
    public function boot(): void
    {
        Route::middleware('api')
            ->prefix('api')
            ->group(__DIR__ . '/../routes/api.php');
    }
}
