<?php

declare(strict_types=1);

namespace Notes\Domain\Entities;

use DateTimeImmutable;
use Notes\Domain\ValueObjects\NoteId;

final class Note
{
    private NoteId $id;
    private string $clientId;
    private string $content;
    private DateTimeImmutable $createdAt;

    public function __construct(
        NoteId $id,
        string $clientId,
        string $content,
        DateTimeImmutable $createdAt
    ) {
        $this->id        = $id;
        $this->clientId  = $clientId;
        $this->content   = $content;
        $this->createdAt = $createdAt;
    }

    public static function create(
        string $id,
        string $clientId,
        string $content
    ): self {
        return new self(
            new NoteId($id),
            $clientId,
            $content,
            new DateTimeImmutable()
        );
    }

    public static function reconstitute(
        string $id,
        string $clientId,
        string $content,
        DateTimeImmutable $createdAt
    ): self {
        return new self(
            new NoteId($id),
            $clientId,
            $content,
            $createdAt
        );
    }

    public function id(): NoteId
    {
        return $this->id;
    }

    public function clientId(): string
    {
        return $this->clientId;
    }

    public function content(): string
    {
        return $this->content;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }
}
