<?php

declare(strict_types=1);

namespace Notes\Domain\ValueObjects;

use InvalidArgumentException;

final class NoteId
{
    private readonly string $value;

    public function __construct(string $value)
    {
        if (!$this->isValidUuid($value)) {
            throw new InvalidArgumentException(
                sprintf('"%s" is not a valid UUID v4.', $value)
            );
        }

        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    private function isValidUuid(string $uuid): bool
    {
        return (bool) preg_match(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i',
            $uuid
        );
    }
}
