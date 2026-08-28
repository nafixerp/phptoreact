<?php

namespace App\Support;

/**
 * Builds the React sidebar from `config/navigation.php`, filtered by the caller's grants.
 *
 * Filtering here is **presentation only**. Every endpoint is independently protected by
 * {@see \App\Http\Middleware\ApiPermissionGuard}; a caller who hand-crafts a request to a
 * hidden module is still refused (§9: "Hiding a frontend button is NOT enough").
 */
final class MenuBuilder
{
    /**
     * @param  list<string>|null  $granted  Permission codes held by the user, or null for a
     *                                      superuser (everything is visible).
     * @return list<array<string, mixed>>
     */
    public static function forUser(?array $granted): array
    {
        $granted = $granted === null ? null : array_map(
            fn ($v) => strtoupper(trim((string) $v)),
            $granted
        );

        $out = [];
        foreach ((array) config('navigation', []) as $top) {
            $items = self::filter($top['items'] ?? [], $granted);
            if ($items !== []) {
                $out[] = ['label' => $top['label'], 'items' => $items];
            }
        }

        return $out;
    }

    /** Every permission code referenced anywhere in the navigation tree. */
    public static function allPermissions(): array
    {
        $codes = [];
        $walk = function (array $nodes) use (&$walk, &$codes): void {
            foreach ($nodes as $n) {
                if (isset($n['children'])) {
                    $walk($n['children']);
                    continue;
                }
                if (!empty($n['permission'])) {
                    $codes[$n['permission']] = true;
                }
            }
        };

        foreach ((array) config('navigation', []) as $top) {
            $walk($top['items'] ?? []);
        }

        ksort($codes);

        return array_keys($codes);
    }

    /** Flat list of every navigable leaf — used by the route registry and the audit tests. */
    public static function leaves(): array
    {
        $leaves = [];
        $walk = function (array $nodes, array $trail) use (&$walk, &$leaves): void {
            foreach ($nodes as $n) {
                $t = [...$trail, $n['label']];
                if (isset($n['children'])) {
                    $walk($n['children'], $t);
                    continue;
                }
                $leaves[] = $n + ['trail' => $t];
            }
        };

        foreach ((array) config('navigation', []) as $top) {
            $walk($top['items'] ?? [], [$top['label']]);
        }

        return $leaves;
    }

    /**
     * @param  list<array<string, mixed>>  $nodes
     * @param  list<string>|null  $granted
     * @return list<array<string, mixed>>
     */
    private static function filter(array $nodes, ?array $granted): array
    {
        $out = [];

        foreach ($nodes as $node) {
            if (isset($node['children'])) {
                $children = self::filter($node['children'], $granted);
                if ($children !== []) {
                    $out[] = [
                        'label' => $node['label'],
                        'icon' => $node['icon'] ?? null,
                        'children' => $children,
                    ];
                }

                continue;
            }

            $permission = $node['permission'] ?? null;

            if ($granted !== null && $permission !== null && !in_array(strtoupper($permission), $granted, true)) {
                continue;
            }

            $out[] = [
                'label' => $node['label'],
                'id' => $node['id'] ?? null,
                'icon' => $node['icon'] ?? null,
                'shortcut' => $node['shortcut'] ?? null,
                'path' => $node['path'] ?? null,
                'permission' => $permission,
                // Legacy menu entries with no registered target: shown but not clickable,
                // so a module never vanishes without explanation.
                'available' => !empty($node['path']),
            ];
        }

        return $out;
    }
}
