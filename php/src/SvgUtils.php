<?php

declare(strict_types=1);

namespace DiceBear;

final class SvgUtils
{
    public static function attrString(array $attributes): string
    {
        $parts = [];
        foreach ($attributes as $key => $value) {
            $parts[] = sprintf('%s="%s"', $key, htmlspecialchars((string) $value, ENT_QUOTES));
        }

        return implode(' ', $parts);
    }

    public static function addBackground(string $body, string $primaryColor, ?string $secondaryColor, string $type, int $rotation): string
    {
        $secondary = $secondaryColor ?? $primaryColor;

        if ($type === 'gradientLinear') {
            $defs = sprintf(
                '<defs><linearGradient id="dicebear-bg" gradientTransform="rotate(%d)"><stop offset="0%%" stop-color="#%s"/><stop offset="100%%" stop-color="#%s"/></linearGradient></defs>',
                $rotation,
                $primaryColor,
                $secondary,
            );

            return $defs . '<rect width="100%" height="100%" fill="url(#dicebear-bg)"/>' . $body;
        }

        return sprintf('<rect width="100%%" height="100%%" fill="#%s"/>', $primaryColor) . $body;
    }

    public static function addTransform(string $body, string $transform): string
    {
        return sprintf('<g transform="%s">%s</g>', $transform, $body);
    }
}
