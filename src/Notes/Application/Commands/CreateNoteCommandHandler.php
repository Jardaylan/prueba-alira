<?php

declare(strict_types=1);

namespace Notes\Application\Commands;

use Notes\Domain\Entities\Note;
use Notes\Domain\Repositories\NoteRepositoryInterface;

final class CreateNoteCommandHandler
{
    public function __construct(
        private readonly NoteRepositoryInterface $repository
    ) {}

    public function handle(CreateNoteCommand $command): void
    {
        $note = Note::create(
            id:       $command->id,
            clientId: $command->clientId,
            content:  $command->content,
        );

        $this->repository->save($note);
    }
}
