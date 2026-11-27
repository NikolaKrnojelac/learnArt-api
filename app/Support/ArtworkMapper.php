<?php

namespace App\Support;

class ArtworkMapper
{
    private const PREFERRED_LABELS = ['unframed', 'overall', 'image', 'sheet'];
    private const SILENT_LABELS = ['unframed', 'overall'];

    
    public static function map(array $item): array
    {
        $creator = $item['creators'][0] ?? [];
        $web = $item['images']['web'] ?? [];
        $width = self::positiveNumber($web['width'] ?? null);
        $height = self::positiveNumber($web['height'] ?? null);

        $cultureList = $item['culture'] ?? null;
        $culture = is_array($cultureList) ? ($cultureList[0] ?? null) : null;

        return [
            'id' => $item['id'],
            'title' => $item['title'],
            'artist' => self::personName($creator['description'] ?? null),
            'artist_bio' => self::stripHtml($creator['biography'] ?? null),
            'date_display' => $item['creation_date'] ?? null,
            'year' => self::parseYear($item['creation_date'] ?? null),
            'medium' => self::capitalizeFirst($item['technique'] ?? null),
            'artwork_type' => $item['type'] ?? null,
            'dimensions' => self::formatDimensions($item['measurements'] ?? null),
            'culture' => $culture,
            'region' => self::region($culture),
            'department' => $item['department'] ?? null,
            'description' => self::stripHtml($item['description'] ?? null),
            'did_you_know' => self::stripHtml($item['did_you_know'] ?? null),
            'credit_line' => $item['creditline'] ?? null,
            'source_url' => $item['url'] ?? null,
            'image_url' => $web['url'] ?? null,
            'aspect_ratio' => ($width && $height) ? $width / $height : 1,
            'shuffle_rank' => crc32((string) $item['id']),
        ];
    }

    // "1599–1600" -> 1599, "mid-1200s" -> 1200, "5th century BCE" -> -450
    public static function parseYear(?string $text): ?int
    {
        if (!$text) {
            return null;
        }

        $year = null;

        if (preg_match('/(\d{3,4})/', $text, $m)) {
            $year = (int) $m[1];
        } elseif (preg_match('/(\d{1,2})(?:st|nd|rd|th) century/i', $text, $m)) {
            $year = ((int) $m[1] - 1) * 100 + 50;
        }

        if ($year === null) {
            return null;
        }

        return preg_match('/\b(BCE|BC)\b|B\.C\./i', $text) ? -$year : $year;
    }

    // "Thomas Cole (American, 1801-1848)" -> "Thomas Cole"
    public static function personName(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        $name = trim(preg_replace('/\s*\(.*\)\s*$/', '', $value));

        return $name !== '' ? $name : null;
    }

    public static function stripHtml(?string $value): ?string
{
    if ($value === null || $value === '') {
        return null;
    }

    $text = preg_replace('/<[^>]*>/', ' ', $value) ?? '';
    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = preg_replace('/\s+/u', ' ', trim($text)) ?? '';

    return $text !== '' ? $text : null;
}

    public static function capitalizeFirst(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return mb_strtoupper(mb_substr($value, 0, 1)) . mb_substr($value, 1);
    }

    // "Italy, Rome, 17th century" -> "Italy"
    public static function region(?string $culture): ?string
    {
        if (!$culture) {
            return null;
        }

        $first = trim(explode(',', $culture)[0]);

        return $first !== '' ? $first : null;
    }

    // "Framed: 111 x 160 cm; Unframed: 76.8 x 127 cm" -> "76.8 × 127 cm"
    public static function formatDimensions(?string $raw): ?string
    {
        if (!$raw) {
            return null;
        }

        $segments = [];

        foreach (explode(';', $raw) as $part) {
            $part = trim($part);
            if ($part === '') {
                continue;
            }

            $colon = strpos($part, ':');
            $label = $colon !== false ? trim(substr($part, 0, $colon)) : '';
            $value = $colon !== false ? substr($part, $colon + 1) : $part;
            $value = preg_replace('/\s*\([^)]*\)/', '', $value);
            $value = trim(preg_replace('/\s+x\s+/', ' × ', $value));

            $segments[] = ['label' => $label, 'value' => $value];
        }

        if ($segments === []) {
            return null;
        }

        $chosen = null;

        foreach (self::PREFERRED_LABELS as $preferred) {
            foreach ($segments as $segment) {
                if (strtolower($segment['label']) === $preferred) {
                    $chosen = $segment;
                    break 2;
                }
            }
        }

        if ($chosen === null) {
            foreach ($segments as $segment) {
                if (strtolower($segment['label']) !== 'framed') {
                    $chosen = $segment;
                    break;
                }
            }
        }

        $chosen ??= $segments[0];

        $label = strtolower($chosen['label']);

        return ($label === '' || in_array($label, self::SILENT_LABELS, true))
            ? $chosen['value']
            : $chosen['label'] . ': ' . $chosen['value'];
    }

    private static function positiveNumber(mixed $value): ?float
    {
        return is_numeric($value) && (float) $value > 0 ? (float) $value : null;
    }
}