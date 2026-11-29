<?php

declare(strict_types=1);

namespace App\DesignSystem;

use Juaniquillo\BackendDesignSystem\Designs\Design;

/**
 * Shared design resolution for the gallery and the example pages.
 *
 * The package binds one design, resolved from the given key, so
 * switching means setting the default before the binding is first
 * resolved. All routes go through here so they cannot drift apart.
 * Unknown keys 404.
 */
final class DesignSwitch
{
    /**
     * @return array{design: Design, designs: array<int, array{key: string, label: string}>, key: string}
     */
    public static function resolve(string $design): array
    {
        $designs = collect(config('backend-design-system.designs', []))
            ->map(fn (array $definition, string $key): array => [
                'key' => $key,
                'label' => (string) ($definition['label'] ?? $key),
            ])
            ->values()
            ->all();

        if (! collect($designs)->contains('key', $design)) {
            abort(404);
        }

        config(['backend-design-system.default' => $design]);
        app()->forgetInstance(Design::class);

        return [
            'design' => app(Design::class),
            'designs' => $designs,
            'key' => $design,
        ];
    }
}
