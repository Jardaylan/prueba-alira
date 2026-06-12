<?php

declare(strict_types=1);

namespace Notes\Application\Queries;

use Notes\Domain\Entities\Note;
use Notes\Domain\Repositories\NoteRepositoryInterface;

final class GetNotesByClientQueryHandler
{
    public function __construct(
        private readonly NoteRepositoryInterface $repository
    ) {}

    /**
     * @return array<int, array{id: string, client_id: string, content: string, created_at: string}>
     */
    public function handle(GetNotesByClientQuery $query): array
    {
        $notes = $this->repository->findByClientId($query->clientId);

        return array_map(
            static fn (Note $note): array => [
                'id'         => $note->id()->value(),
                'client_id'  => $note->clientId(),
                'content'    => $note->content(),
                'created_at' => $note->createdAt()->format(\DateTimeInterface::ATOM),
            ],
            $notes
        );
    }
}
