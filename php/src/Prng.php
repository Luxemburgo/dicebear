<?php

declare(strict_types=1);

namespace DiceBear;

final class Prng
{
    private int $state;

    public function __construct(string $seed = '')
    {
        $hash = hash('sha256', $seed === '' ? 'dicebear' : $seed);
        $this->state = (int) hexdec(substr($hash, 0, 8));
        if ($this->state === 0) {
            $this->state = 1;
        }
    }

    private function nextInt32(): int
    {
        $x = $this->state;
        $x ^= ($x << 13) & 0xFFFFFFFF;
        $x ^= ($x >> 17);
        $x ^= ($x << 5) & 0xFFFFFFFF;
        $this->state = $x & 0xFFFFFFFF;

        return $this->state;
    }

    public function nextFloat(): float
    {
        return $this->nextInt32() / 0xFFFFFFFF;
    }

    public function integer(int $min, int $max): int
    {
        if ($max < $min) {
            [$min, $max] = [$max, $min];
        }

        return $min + (int) floor($this->nextFloat() * (($max - $min) + 1));
    }

    public function pick(array $items, mixed $default = null): mixed
    {
        if (count($items) === 0) {
            return $default;
        }

        return $items[$this->integer(0, count($items) - 1)];
    }
}
