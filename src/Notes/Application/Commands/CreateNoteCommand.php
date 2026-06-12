<?php

declare(strict_types=1);

namespace Notes\Application\Commands;

final class CreateNoteCommand
{
    public function __construct(
        public readonly string $id,
        public readonly string $clientId,
        public readonly string $content,
    ) {}
}
