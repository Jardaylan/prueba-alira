<?php

declare(strict_types=1);

namespace Notes\Infrastructure\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Notes\Application\Commands\CreateNoteCommand;
use Notes\Application\Commands\CreateNoteCommandHandler;
use Notes\Application\Queries\GetNotesByClientQuery;
use Notes\Application\Queries\GetNotesByClientQueryHandler;
use Notes\Infrastructure\Http\Requests\CreateNoteRequest;

final class NoteController extends Controller
{
    public function __construct(
        private readonly CreateNoteCommandHandler   $createHandler,
        private readonly GetNotesByClientQueryHandler $queryHandler,
    ) {}

    /**
     * POST /api/notes
     * Crea una nueva nota de cliente.
     * Retorna HTTP 201 sin cuerpo en caso de éxito.
     */
    public function store(CreateNoteRequest $request): \Symfony\Component\HttpFoundation\Response
    {
        try {
            $command = new CreateNoteCommand(
                id:       $request->validated('id'),
                clientId: $request->validated('client_id'),
                content:  $request->validated('content'),
            );

            $this->createHandler->handle($command);

            return response()->noContent(201);
        } catch (\Throwable $th) {
            logger("Ocurrió un error al procesar la solicitud.", ['error' => $th->getMessage()]);
            return response()->json([
                'message' => 'Ocurrió un error al procesar la solicitud. el registro puede que no se haya guardado o este duplicado',
            ], 500);
        }
    }

    /**
     * GET /api/notes?client_id={uuid}
     * Retorna todas las notas de un cliente en formato ISO 8601.
     */
    public function index(Request $request): JsonResponse
    {
        $clientId = $request->query('client_id', '');

        // Validación inline del query param
        if (empty($clientId) || !$this->isValidUuid((string) $clientId)) {
            return response()->json([
                'message' => 'Los datos proporcionados no son válidos.',
                'errors'  => [
                    'client_id' => ['El parámetro client_id debe ser un UUID v4 válido.'],
                ],
            ], 422);
        }

        $query  = new GetNotesByClientQuery(clientId: (string) $clientId);
        $result = $this->queryHandler->handle($query);

        return response()->json($result, 200);
    }

    private function isValidUuid(string $uuid): bool
    {
        return (bool) preg_match(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i',
            $uuid
        );
    }
}
