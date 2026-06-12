<?php

declare(strict_types=1);

namespace Notes\Infrastructure\Repositories;

use DateTimeImmutable;
use Notes\Domain\Entities\Note;
use Notes\Domain\Repositories\NoteRepositoryInterface;
use Notes\Infrastructure\Models\EloquentNoteModel;

final class EloquentNoteRepository implements NoteRepositoryInterface
{
    /**
     * Persiste la entidad de dominio Note mapeándola al modelo Eloquent.
     */
    public function save(Note $note): void
    {
        EloquentNoteModel::create([
            'id'         => $note->id()->value(),
            'client_id'  => $note->clientId(),
            'content'    => $note->content(),
            'created_at' => $note->createdAt()->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Recupera notas por clientId y las mapea de vuelta a entidades de dominio.
     *
     * @return Note[]
     */
    public function findByClientId(string $clientId): array
    {
        return EloquentNoteModel::where('client_id', $clientId)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(static fn (EloquentNoteModel $model): Note => Note::reconstitute(
                id:        $model->id,
                clientId:  $model->client_id,
                content:   $model->content,
                createdAt: new DateTimeImmutable($model->created_at->toDateTimeString()),
            ))
            ->all();
    }
}
