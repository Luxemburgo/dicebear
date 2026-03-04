<?php

declare(strict_types=1);

require __DIR__ . '/../src/Prng.php';
require __DIR__ . '/../src/SvgUtils.php';
require __DIR__ . '/../src/AvatarResult.php';
require __DIR__ . '/../src/DiceBear.php';

use DiceBear\DiceBear;

$avatar = DiceBear::createAvatar(
    static fn(array $ctx): array => [
        'attributes' => [
            'viewBox' => '0 0 100 100',
        ],
        'body' => '<circle cx="50" cy="50" r="24" fill="#fff"/><circle cx="42" cy="45" r="4"/><circle cx="58" cy="45" r="4"/><path d="M38 60 Q50 70 62 60" stroke="#000" fill="transparent"/>',
        'extra' => [
            'seedUsed' => $ctx['options']['seed'] ?? null,
        ],
    ],
    [
        'seed' => 'maria',
        'size' => 128,
        'backgroundColor' => ['0066ff', '00ccff'],
        'backgroundType' => ['gradientLinear'],
        'rotate' => 5,
    ],
);

echo $avatar->toString() . PHP_EOL;
