<?php

declare(strict_types=1);

require __DIR__ . '/../src/Prng.php';
require __DIR__ . '/../src/SvgUtils.php';
require __DIR__ . '/../src/AvatarResult.php';
require __DIR__ . '/../src/DiceBear.php';

use DiceBear\DiceBear;

$style = static fn(array $ctx): array => [
    'attributes' => [
        'viewBox' => '0 0 100 100',
    ],
    'body' => '<rect x="25" y="25" width="50" height="50"/>',
];

$one = DiceBear::createAvatar($style, ['seed' => 'abc', 'backgroundColor' => ['ff0000']]);
$two = DiceBear::createAvatar($style, ['seed' => 'abc', 'backgroundColor' => ['ff0000']]);

if ($one->toString() !== $two->toString()) {
    fwrite(STDERR, "Determinism check failed\n");
    exit(1);
}

if (!str_starts_with($one->toDataUri(), 'data:image/svg+xml;utf8,')) {
    fwrite(STDERR, "Data URI prefix check failed\n");
    exit(1);
}

echo "OK\n";
