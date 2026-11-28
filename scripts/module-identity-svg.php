<?php
use Components\Support\Palette;

function declarations(string $css): array
{
    preg_match_all('/--color-([\w-]+)\s*:\s*([^;]+);/', $css, $matches, PREG_SET_ORDER);
    $colors = [];
    foreach ($matches as $match) {
        $colors[$match[1]] = trim($match[2]);
    }
    return $colors;
}

function palettes(string $app): array
{
    $base = declarations(file_get_contents($app . '/node_modules/tailwindcss/theme.css'));
    $theme = file_get_contents($app . '/appui/assets/css/tailwind.input.css');
    if (!preg_match('/^:where\(\.dark, \[data-theme="dark"\]\)\s*\{([^}]+)\}/m', $theme, $dark, PREG_OFFSET_CAPTURE)) {
        throw new RuntimeException('BeezUI dark palette missing');
    }
    $light = array_replace($base, declarations(substr($theme, 0, $dark[0][1])));
    return [$light, array_replace($light, declarations($dark[1][0]))];
}

function colorValue(string $token, array $palette): string
{
    if (preg_match('/^\[(#[0-9a-f]{6})\]$/i', $token, $hex)) {
        return $hex[1];
    }
    [$name, $opacity] = array_pad(explode('/', $token, 2), 2, null);
    $value = $palette[$name] ?? '';
    if (preg_match('/^var\(--color-([\w-]+)\)$/', $value, $alias)) {
        $value = $palette[$alias[1]] ?? '';
    }
    if (!preg_match('/^(?:#[\da-f]{3,8}|oklch\([.\d%\s-]+\))$/i', $value)) {
        throw new RuntimeException("Unknown BeezUI color $token ($value)");
    }
    return $opacity === null ? $value : "color-mix(in oklab, $value $opacity%, transparent)";
}

function tileColors(string $classes, array $palette, bool $dark): array
{
    // CloudLoader's runtime status color has a neutral default in the app.
    $classes = str_replace('configuration-license-icon', 'bg-slate-400/80', $classes);
    $colors = ['bg' => 'transparent', 'text' => colorValue('primary', $palette), 'stroke' => 'none'];
    foreach (preg_split('/\s+/', trim($classes)) as $class) {
        if (!preg_match('/^(dark:)?(bg|text|stroke)-(.+)$/', $class, $parts)) {
            throw new RuntimeException("Unknown identity class $class");
        }
        if ($parts[1] === '' || $dark) {
            $colors[$parts[2]] = colorValue($parts[3], $palette);
        }
    }
    return $colors;
}

function literalProperty(string $source, string $name, ?string $fallback = null): string
{
    // Module artwork is either one PHP single-quoted literal or joined literals.
    $literal = "'(?:[^'\\\\]|\\\\.)*'";
    $assignment = '~\$this->' . $name . '\s*=\s*(' . $literal . '(?:\s*\.\s*' . $literal . ')*)\s*;~s';
    if (!preg_match($assignment, $source, $match)) {
        if ($fallback !== null) {
            return $fallback;
        }
        throw new RuntimeException("Missing literal module property: $name");
    }
    preg_match_all('~' . $literal . '~s', $match[1], $parts);
    $value = '';
    foreach ($parts[0] as $part) {
        $value .= strtr(substr($part, 1, -1), ["\\'" => "'", "\\\\" => "\\"]);
    }
    return trim($value);
}

function tileImage(string $svg, string $classes, array $palettes): string
{
    $doc = new DOMDocument();
    if (!$doc->loadXML($svg, LIBXML_NONET) || $doc->doctype || $doc->documentElement->localName !== 'svg') {
        throw new RuntimeException('Invalid module SVG');
    }
    $art = $doc->documentElement;
    $artClasses = explode(' ', $art->getAttribute('class'));
    // Keep the source viewBox, paint, paths, brand styles and aspect ratio.
    $art->setAttribute('id', 'module-art');
    $art->setAttribute('width', '16');
    $art->setAttribute('height', '16');
    if (in_array('fill-current', $artClasses, true)) {
        $art->setAttribute('fill', 'currentColor');
    }
    $transform = '';
    if (in_array('rotate-90', $artClasses, true)) {
        $transform .= 'rotate(90 12 12) ';
    }
    if (in_array('-scale-x-100', $artClasses, true)) {
        $transform .= 'translate(24 0) scale(-1 1)';
    }
    $image = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="48" height="24" viewBox="0 0 48 24">' . "\n";
    $image .= '<defs>' . $doc->saveXML($art) . "</defs>\n";
    $classes = Palette::moduleIconClasses($classes);
    foreach ($palettes as $mode => $palette) {
        $colors = tileColors($classes, $palette, $mode === 1);
        $x = $mode * 24;
        $image .= "<g transform=\"translate($x 0)\"><rect width=\"24\" height=\"24\" rx=\"6\" fill=\"{$colors['bg']}\"/>";
        $image .= '<g' . ($transform === '' ? '' : ' transform="' . trim($transform) . '"') . '>';
        $image .= "<use xlink:href=\"#module-art\" x=\"4\" y=\"4\" color=\"{$colors['text']}\" stroke=\"{$colors['stroke']}\"/></g></g>\n";
    }
    return $image . "</svg>\n";
}
