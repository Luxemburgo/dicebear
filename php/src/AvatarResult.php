<?php

declare(strict_types=1);

namespace DiceBear;

final class AvatarResult
{
    public function __construct(
        private string $svg,
        private array $extra = [],
    ) {
    }

    public function toString(): string
    {
        return $this->svg;
    }

    public function toJson(): array
    {
        return [
            'svg' => $this->svg,
            'extra' => $this->extra,
        ];
    }

    public function toDataUri(): string
    {
        return 'data:image/svg+xml;utf8,' . rawurlencode($this->svg);
    }
}
