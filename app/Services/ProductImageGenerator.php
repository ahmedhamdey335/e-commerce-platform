<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class ProductImageGenerator
{
    /**
     * Category color palettes: [startRGB, endRGB, accentRGB, softAccentRGB, label].
     *
     * @var array<string, array{start: array{int, int, int}, end: array{int, int, int}, accent: array{int, int, int}, soft: array{int, int, int}, label: string}>
     */
    private const PALETTES = [
        'electronics-audio' => [
            'start' => [30, 27, 75],
            'end' => [79, 70, 229],
            'accent' => [165, 180, 252],
            'soft' => [99, 102, 241],
            'label' => 'ELECTRONICS & AUDIO',
        ],
        'computers-accessories' => [
            'start' => [15, 23, 42],
            'end' => [2, 132, 199],
            'accent' => [125, 211, 252],
            'soft' => [56, 189, 248],
            'label' => 'COMPUTERS & GEAR',
        ],
        'home-living' => [
            'start' => [67, 20, 7],
            'end' => [194, 65, 12],
            'accent' => [253, 186, 116],
            'soft' => [234, 88, 12],
            'label' => 'HOME & LIVING',
        ],
        'fashion-apparel' => [
            'start' => [17, 24, 39],
            'end' => [15, 118, 110],
            'accent' => [153, 246, 228],
            'soft' => [20, 184, 166],
            'label' => 'FASHION & APPAREL',
        ],
        'sports-fitness' => [
            'start' => [6, 78, 59],
            'end' => [16, 185, 129],
            'accent' => [167, 243, 208],
            'soft' => [52, 211, 153],
            'label' => 'SPORTS & FITNESS',
        ],
        'beauty-personal-care' => [
            'start' => [76, 5, 25],
            'end' => [190, 24, 93],
            'accent' => [251, 207, 232],
            'soft' => [236, 72, 153],
            'label' => 'BEAUTY & CARE',
        ],
    ];

    /**
     * Generate a crisp, lightweight 800x600 category-themed JPEG product image in storage/app/public/products/.
     * Returns the relative disk path (e.g. "products/{slug}.jpg"), or null if GD is unavailable.
     */
    public static function generate(string $slug, string $name, string $categorySlug): ?string
    {
        if (! function_exists('imagecreatetruecolor') || ! function_exists('imagejpeg')) {
            return null;
        }

        $relativePath = "products/{$slug}.jpg";
        $disk = Storage::disk('public');

        if ($disk->exists($relativePath)) {
            return $relativePath;
        }

        $width = 800;
        $height = 600;
        $palette = self::PALETTES[$categorySlug] ?? self::PALETTES['electronics-audio'];
        $seed = crc32($slug);

        $img = imagecreatetruecolor($width, $height);
        if ($img === false) {
            return null;
        }

        imagealphablending($img, true);

        // Smooth diagonal-tinted vertical gradient background
        [$r1, $g1, $b1] = $palette['start'];
        [$r2, $g2, $b2] = $palette['end'];
        $shift = (($seed % 17) - 8);

        for ($y = 0; $y < $height; $y++) {
            $ratio = $y / ($height - 1);
            $r = max(0, min(255, (int) round($r1 + ($r2 - $r1) * $ratio + $shift)));
            $g = max(0, min(255, (int) round($g1 + ($g2 - $g1) * $ratio + $shift)));
            $b = max(0, min(255, (int) round($b1 + ($b2 - $b1) * $ratio + $shift)));
            $lineColor = imagecolorallocate($img, $r, $g, $b);
            imageline($img, 0, $y, $width, $y, $lineColor);
        }

        // Translucent ambient decorative circles
        [$ar, $ag, $ab] = $palette['accent'];
        [$sr, $sg, $sb] = $palette['soft'];
        $glow1 = imagecolorallocatealpha($img, $ar, $ag, $ab, 108);
        $glow2 = imagecolorallocatealpha($img, $sr, $sg, $sb, 96);
        $ringColor = imagecolorallocatealpha($img, 255, 255, 255, 102);

        $cx1 = 580 + ($seed % 120);
        $cy1 = 110 + (($seed >> 4) % 90);
        imagefilledellipse($img, $cx1, $cy1, 380, 380, $glow1);

        $cx2 = 140 + (($seed >> 8) % 100);
        $cy2 = 470 + (($seed >> 12) % 70);
        imagefilledellipse($img, $cx2, $cy2, 320, 320, $glow2);

        // Subtle geometric product stage card in center
        $cardBg = imagecolorallocatealpha($img, 255, 255, 255, 110);
        $cardBorder = imagecolorallocatealpha($img, 255, 255, 255, 84);
        imagefilledrectangle($img, 56, 56, $width - 56, $height - 56, $cardBg);
        imagerectangle($img, 56, 56, $width - 56, $height - 56, $cardBorder);

        // Category-themed centerpiece illustration
        $white = imagecolorallocate($img, 255, 255, 255);
        $softWhite = imagecolorallocatealpha($img, 255, 255, 255, 50);
        $accentSolid = imagecolorallocate($img, $ar, $ag, $ab);
        $darkGlass = imagecolorallocatealpha($img, 15, 23, 42, 65);

        self::drawCategoryMotif($img, $categorySlug, $seed, $white, $softWhite, $accentSolid, $darkGlass, $ringColor);

        // Top-left category pill
        $pillBg = imagecolorallocatealpha($img, 15, 23, 42, 55);
        $label = $palette['label'];
        $pillWidth = strlen($label) * 9 + 34;
        imagefilledrectangle($img, 88, 86, 88 + $pillWidth, 122, $pillBg);
        imagerectangle($img, 88, 86, 88 + $pillWidth, 122, $cardBorder);
        imagestring($img, 4, 105, 96, $label, $accentSolid);

        // Bottom typography band with crisp product name
        $bandBg = imagecolorallocatealpha($img, 15, 23, 42, 42);
        imagefilledrectangle($img, 56, $height - 154, $width - 56, $height - 56, $bandBg);

        $titleLines = self::wrapLines(strtoupper($name), 38, 2);
        $startY = count($titleLines) === 1 ? $height - 116 : $height - 130;
        foreach ($titleLines as $idx => $line) {
            imagestring($img, 5, 88, $startY + ($idx * 26), $line, $white);
        }

        // Subtle brand watermark bottom-right
        $brandText = 'COMMERCE MARKETPLACE';
        imagestring($img, 2, $width - 215, $height - 82, $brandText, $accentSolid);

        ob_start();
        imagejpeg($img, null, 84);
        $binary = ob_get_clean();
        imagedestroy($img);

        if ($binary === false || $binary === '') {
            return null;
        }

        $disk->put($relativePath, $binary);

        return $relativePath;
    }

    /**
     * Draw a category-specific minimalist geometric illustration in the upper-center stage.
     */
    private static function drawCategoryMotif(
        \GdImage $img,
        string $categorySlug,
        int $seed,
        int $white,
        int $softWhite,
        int $accent,
        int $darkGlass,
        int $ringColor
    ): void {
        $cx = 400;
        $cy = 265;

        // Concentric halo rings
        imageellipse($img, $cx, $cy, 260, 260, $ringColor);
        imageellipse($img, $cx, $cy, 210, 210, $ringColor);

        switch ($categorySlug) {
            case 'electronics-audio':
                // Stylized device / acoustic wave centerpiece
                imagefilledellipse($img, $cx, $cy, 156, 156, $darkGlass);
                imageellipse($img, $cx, $cy, 156, 156, $accent);
                imagefilledellipse($img, $cx, $cy, 88, 88, $softWhite);
                imagefilledellipse($img, $cx, $cy, 36, 36, $white);
                for ($i = -3; $i <= 3; $i++) {
                    $barH = 24 + ((abs($i * 19 + $seed) % 45));
                    $bx = $cx + ($i * 22);
                    imagefilledrectangle($img, $bx - 4, $cy - (int) ($barH / 2), $bx + 4, $cy + (int) ($barH / 2), $accent);
                }
                break;

            case 'computers-accessories':
                // Minimalist display / workstation geometry
                imagefilledrectangle($img, $cx - 115, $cy - 70, $cx + 115, $cy + 45, $darkGlass);
                imagerectangle($img, $cx - 115, $cy - 70, $cx + 115, $cy + 45, $accent);
                imagefilledrectangle($img, $cx - 98, $cy - 54, $cx + 98, $cy + 28, $softWhite);
                imagefilledrectangle($img, $cx - 16, $cy + 45, $cx + 16, $cy + 74, $accent);
                imagefilledrectangle($img, $cx - 64, $cy + 72, $cx + 64, $cy + 82, $white);
                break;

            case 'home-living':
                // Architectural arch & warm pendant lamp silhouette
                imagefilledellipse($img, $cx, $cy - 10, 140, 140, $darkGlass);
                imagefilledrectangle($img, $cx - 70, $cy - 10, $cx + 70, $cy + 82, $darkGlass);
                imagefilledellipse($img, $cx, $cy - 18, 84, 84, $accent);
                imagefilledrectangle($img, $cx - 34, $cy + 24, $cx + 34, $cy + 78, $softWhite);
                imageline($img, $cx, $cy - 110, $cx, $cy - 60, $white);
                break;

            case 'fashion-apparel':
                // Tailored geometric diamond crest
                $diamond = [
                    $cx, $cy - 92,
                    $cx + 96, $cy,
                    $cx, $cy + 92,
                    $cx - 96, $cy,
                ];
                imagefilledpolygon($img, $diamond, $darkGlass);
                imagepolygon($img, $diamond, $accent);
                $inner = [
                    $cx, $cy - 56,
                    $cx + 58, $cy,
                    $cx, $cy + 56,
                    $cx - 58, $cy,
                ];
                imagefilledpolygon($img, $inner, $softWhite);
                imagefilledellipse($img, $cx, $cy, 24, 24, $white);
                break;

            case 'sports-fitness':
                // Kinetic pulse rings & twin motion bars
                imagefilledellipse($img, $cx, $cy, 150, 150, $darkGlass);
                imageellipse($img, $cx, $cy, 150, 150, $white);
                for ($i = -2; $i <= 2; $i++) {
                    $x = $cx + ($i * 28);
                    $h = 34 + (2 - abs($i)) * 22;
                    imagefilledrectangle($img, $x - 8, $cy - $h, $x + 8, $cy + $h, $i === 0 ? $white : $accent);
                }
                break;

            default:
                // Botanical / skincare droplet & serene rings
                imagefilledellipse($img, $cx, $cy + 14, 130, 130, $darkGlass);
                imagefilledellipse($img, $cx - 26, $cy - 12, 74, 74, $softWhite);
                imagefilledellipse($img, $cx + 28, $cy + 18, 64, 64, $accent);
                imageellipse($img, $cx, $cy + 6, 154, 154, $white);
                break;
        }
    }

    /**
     * Wrap text cleanly into a maximum number of lines for GD built-in fonts.
     *
     * @return list<string>
     */
    private static function wrapLines(string $text, int $maxChars, int $maxLines): array
    {
        $words = preg_split('/\s+/', trim($text)) ?: [];
        $lines = [];
        $current = '';
        $truncated = false;

        foreach ($words as $word) {
            if ($word === '') {
                continue;
            }

            $candidate = $current === '' ? $word : "{$current} {$word}";
            if (strlen($candidate) <= $maxChars) {
                $current = $candidate;

                continue;
            }

            if (count($lines) < $maxLines - 1) {
                if ($current !== '') {
                    $lines[] = $current;
                    $current = $word;
                } else {
                    $lines[] = substr($word, 0, $maxChars);
                    $current = substr($word, $maxChars);
                }
            } else {
                $truncated = true;
                break;
            }
        }

        if ($current !== '' && count($lines) < $maxLines) {
            if ($truncated || strlen($current) > $maxChars) {
                $base = strlen($current) > $maxChars - 3
                    ? rtrim(substr($current, 0, $maxChars - 3))
                    : $current;
                $lines[] = $base.'...';
            } else {
                $lines[] = $current;
            }
        }

        return $lines;
    }
}
