<?php

declare(strict_types=1);

namespace Notes\Application\Queries;

final class GetNotesByClientQuery
{
    public function __construct(
        public readonly string $clientId,
    ) {}
}
