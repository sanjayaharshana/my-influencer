<?php

declare(strict_types=1);

namespace App\Support;

final class InfluencerNiches
{
    /** @var array<string, array{label: string, image?: string, items: list<array{slug: string, label: string, image?: string}>}>|null */
    private static ?array $groups = null;

    /**
     * @return array<string, array{label: string, image?: string, items: list<array{slug: string, label: string, image?: string}>}>
     */
    public static function groups(): array
    {
        if (self::$groups === null) {
            /** @var array<string, array{label: string, image?: string, items: list<array{slug: string, label: string, image?: string}>}> $g */
            $g = config('influencer_niches', []);
            self::$groups = is_array($g) ? $g : [];
        }

        return self::$groups;
    }

    /** @return list<string> */
    public static function allSlugs(): array
    {
        $slugs = [];
        foreach (self::groups() as $group) {
            foreach ($group['items'] ?? [] as $item) {
                if (isset($item['slug']) && is_string($item['slug']) && $item['slug'] !== '') {
                    $slugs[] = $item['slug'];
                }
            }
        }

        return array_values(array_unique($slugs));
    }

    /** @return array<string, string> slug => label */
    public static function labelMap(): array
    {
        $map = [];
        foreach (self::groups() as $group) {
            foreach ($group['items'] ?? [] as $item) {
                if (isset($item['slug'], $item['label']) && is_string($item['slug'])) {
                    $map[$item['slug']] = (string) $item['label'];
                }
            }
        }

        return $map;
    }

    /**
     * @param  list<string>|array<int, string>  $slugs
     * @return list<string>
     */
    public static function labelsFor(array $slugs): array
    {
        $map = self::labelMap();
        $out = [];
        foreach ($slugs as $s) {
            $k = trim((string) $s);
            if ($k === '') {
                continue;
            }
            $out[] = $map[$k] ?? $k;
        }

        return $out;
    }
}
