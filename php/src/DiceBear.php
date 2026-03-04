<?php

declare(strict_types=1);

namespace DiceBear;

final class DiceBear
{
    /**
     * @param callable(array{prng: Prng, options: array}): array{attributes: array<string, scalar>, body: string, extra?: array} $styleFactory
     */
    public static function createAvatar(callable $styleFactory, array $options = []): AvatarResult
    {
        $seed = (string) ($options['seed'] ?? '');
        $prng = new Prng($seed);

        $result = $styleFactory([
            'prng' => $prng,
            'options' => $options,
        ]);

        $attributes = $result['attributes'] ?? [
            'xmlns' => 'http://www.w3.org/2000/svg',
            'viewBox' => '0 0 100 100',
        ];

        if (!array_key_exists('xmlns', $attributes)) {
            $attributes['xmlns'] = 'http://www.w3.org/2000/svg';
        }

        $body = $result['body'] ?? '';

        if (isset($options['size'])) {
            $attributes['width'] = (string) $options['size'];
            $attributes['height'] = (string) $options['size'];
        }

        $backgroundType = $prng->pick($options['backgroundType'] ?? [], 'solid');
        $backgroundColors = $options['backgroundColor'] ?? [];
        $primary = $prng->pick($backgroundColors, 'transparent');
        $secondary = $prng->pick($backgroundColors, $primary);
        $rotation = $prng->integer(-180, 180);

        if ($primary !== 'transparent') {
            $body = SvgUtils::addBackground($body, (string) $primary, (string) $secondary, (string) $backgroundType, $rotation);
        }

        $transforms = [];

        if (!empty($options['flip'])) {
            $transforms[] = 'translate(100, 0) scale(-1, 1)';
        }

        if (isset($options['rotate']) && (int) $options['rotate'] !== 0) {
            $transforms[] = sprintf('rotate(%d 50 50)', (int) $options['rotate']);
        }

        if (isset($options['scale']) && (int) $options['scale'] !== 100) {
            $scale = ((int) $options['scale']) / 100;
            $offset = 50 * (1 - $scale);
            $transforms[] = sprintf('translate(%F %F) scale(%F)', $offset, $offset, $scale);
        }

        if (isset($options['translateX']) || isset($options['translateY'])) {
            $x = (int) ($options['translateX'] ?? 0);
            $y = (int) ($options['translateY'] ?? 0);
            $transforms[] = sprintf('translate(%d %d)', $x, $y);
        }

        if (count($transforms) > 0) {
            $body = SvgUtils::addTransform($body, implode(' ', $transforms));
        }

        $svg = sprintf('<svg %s>%s</svg>', SvgUtils::attrString($attributes), $body);

        return new AvatarResult($svg, [
            'primaryBackgroundColor' => $primary,
            'secondaryBackgroundColor' => $secondary,
            'backgroundType' => $backgroundType,
            'backgroundRotation' => $rotation,
            ...($result['extra'] ?? []),
        ]);
    }
}
