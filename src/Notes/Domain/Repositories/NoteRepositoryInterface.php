<?php

declare(strict_types=1);

namespace Notes\Domain\Repositories;

use Notes\Domain\Entities\Note;

interface NoteRepositoryInterface
{
    /**
     * Persiste una entidad Note en el almacenamiento.
     */
    public function save(Note $note): void;

    /**
     * Retorna todas las notas asociadas a un clientId.
     *
     * @return Note[]
     */
    public function findByClientId(string $clientId): array;
}
