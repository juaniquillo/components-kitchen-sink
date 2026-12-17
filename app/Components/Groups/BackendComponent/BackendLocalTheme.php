<?php

declare(strict_types=1);

namespace App\Components\Groups\BackendComponent;

use App\Components\Contracts\Component;
use App\Components\Options\ContainerOptions;
use App\Components\Options\Enums\Items;
use App\Components\Options\Enums\Justify;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\MainBackendComponent;
use Juaniquillo\BackendComponents\Themes\LocalThemeManager;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

/**
 * Shows backend components styled from the app-local theme folder under
 * resources/views/_themes/tailwind, resolved with LocalThemeManager.
 */
class BackendLocalTheme implements Component
{
    use IsGroup;

    public const NAME = 'Backend Local Theme';

    public function options(): GroupOptions
    {
        return new GroupOptions(
            container: new ContainerOptions(
                flexColumn: true,
                justify: Justify::Start,
                items: Items::Stretch,
            ),
        );
    }

    /** @return array<array-key, mixed> */
    public function items(): array
    {
        return [
            self::card(),
            self::form(),
            self::type(),
            self::layout(),
        ];
    }

    public static function card(): BackendComponent
    {
        return self::local(ComponentEnum::DIV)
            ->setTheme('card', ['container', 'elevated'])
            ->setContents([
                self::local(ComponentEnum::DIV)
                    ->setTheme('card', 'header')
                    ->setContent(
                        self::local(ComponentEnum::H2)
                            ->setContent('Local card')
                            ->setTheme('type', 'wordmark')
                    ),
                self::local(ComponentEnum::DIV)
                    ->setTheme('card', 'body')
                    ->setContent(
                        self::local(ComponentEnum::PARAGRAPH)
                            ->setContent('These card sections resolve from the app-local card theme.')
                            ->setTheme('type', 'lead')
                    ),
                self::local(ComponentEnum::DIV)
                    ->setTheme('card', 'footer')
                    ->setContent(
                        self::local(ComponentEnum::SPAN)
                            ->setContent('Local card theme')
                            ->setTheme('type', 'note')
                    ),
            ]);
    }

    public static function form(): BackendComponent
    {
        $wrapper = self::local(ComponentEnum::DIV)
            ->setThemes([
                'inputs' => ['wrapper', 'wrapper-dark'],
                'margin' => 'bottom-sm',
            ])
            ->setContents([
                self::local(ComponentEnum::LABEL)
                    ->setContent('Email')
                    ->setTheme('inputs', 'ig_label'),
                self::local(ComponentEnum::EMAIL_INPUT)
                    ->setAttribute('type', 'email')
                    ->setAttribute('name', 'local-email')
                    ->setAttribute('placeholder', 'you@example.com')
                    ->setThemes([
                        'inputs' => ['ig_text', 'ig_text_dark'],
                    ]),
            ]);

        $checkbox = self::local(ComponentEnum::DIV)
            ->setThemes([
                'display' => 'flex',
                'flex' => ['items-center', 'gap-sm'],
                'margin' => 'bottom-sm',
            ])
            ->setContents([
                self::local(ComponentEnum::CHECKBOX_INPUT)
                    ->setAttribute('id', 'local-updates')
                    ->setAttribute('name', 'local-updates')
                    ->setAttribute('value', '1')
                    ->setThemes([
                        'inputs' => ['checkbox', 'checkbox-dark'],
                    ]),
                self::local(ComponentEnum::LABEL)
                    ->setContent('Product updates')
                    ->setAttribute('for', 'local-updates')
                    ->setTheme('type', 'note'),
            ]);

        $radio = self::local(ComponentEnum::DIV)
            ->setThemes([
                'display' => 'flex',
                'flex' => ['items-center', 'gap-sm'],
                'margin' => 'bottom-sm',
            ])
            ->setContents([
                self::local(ComponentEnum::RADIO_INPUT)
                    ->setAttribute('id', 'local-plan-free')
                    ->setAttribute('name', 'local-plan')
                    ->setAttribute('value', 'free')
                    ->setThemes([
                        'inputs' => ['radio', 'radio-dark'],
                    ]),
                self::local(ComponentEnum::LABEL)
                    ->setContent('Free plan')
                    ->setAttribute('for', 'local-plan-free')
                    ->setTheme('type', 'note'),
            ]);

        return self::local(ComponentEnum::FORM)
            ->setAttribute('action', '#')
            ->setAttribute('method', 'get')
            ->setSetting('disable_csrf', true)
            ->setSetting('disable_method_input', true)
            ->setThemes([
                'display' => 'flex',
                'flex' => ['col', 'gap-sm'],
                'padding' => 'sm',
                'color' => ['default', 'default-dark'],
            ])
            ->setContents([
                $wrapper,
                self::field('local-name', 'Name', self::local(ComponentEnum::TEXT_INPUT)
                    ->setAttribute('id', 'local-name')
                    ->setAttribute('name', 'local-name')
                    ->setAttribute('placeholder', 'Your name')
                    ->setThemes(['inputs' => ['text', 'text-dark']])),
                self::field('local-bio', 'Bio', self::local(ComponentEnum::TEXTAREA)
                    ->setAttribute('id', 'local-bio')
                    ->setAttribute('name', 'local-bio')
                    ->setAttribute('placeholder', 'Tell us about yourself')
                    ->setThemes(['inputs' => ['textarea', 'textarea-dark']])),
                $checkbox,
                $radio,
            ]);
    }

    public static function type(): BackendComponent
    {
        $row = self::local(ComponentEnum::DIV)->setThemes([
            'display' => 'flex',
            'flex' => ['col', 'gap-sm'],
        ]);

        $voices = [
            ['span', 'eyebrow', 'Eyebrow voice'],
            ['paragraph', 'lead', 'Lead paragraph voice'],
            ['span', 'note', 'Note voice'],
            ['paragraph', 'struck', 'Struck price'],
            ['span', 'price', '$24/mo'],
            ['span', 'figure', '$48,290'],
            ['span', 'wordmark', 'Acme Studio'],
        ];

        foreach ($voices as [$tag, $variant, $text]) {
            $component = match ($tag) {
                'paragraph' => ComponentEnum::PARAGRAPH,
                default => ComponentEnum::SPAN,
            };

            $row->setContent(
                self::local($component)
                    ->setContent($text)
                    ->setTheme('type', $variant)
            );
        }

        return $row;
    }

    public static function layout(): BackendComponent
    {
        return self::local(ComponentEnum::DIV)
            ->setThemes([
                'display' => 'flex',
                'flex' => ['row', 'wrap', 'gap-sm'],
                'padding' => ['x-sm', 'y-xs'],
                'margin' => 'y-xs',
                'color' => ['default', 'default-dark'],
            ])
            ->setContents([
                self::local(ComponentEnum::SPAN)
                    ->setContent('Wraps')
                    ->setTheme('type', 'note'),
                self::local(ComponentEnum::SPAN)
                    ->setContent('on narrow')
                    ->setTheme('type', 'note'),
                self::local(ComponentEnum::SPAN)
                    ->setContent('screens')
                    ->setTheme('type', 'note'),
            ]);
    }

    private static function local(ComponentEnum $type): MainBackendComponent
    {
        return new MainBackendComponent(name: $type, themeManager: new LocalThemeManager);
    }

    private static function field(string $id, string $label, BackendComponent $control): BackendComponent
    {
        return self::local(ComponentEnum::DIV)
            ->setTheme('margin', 'bottom-sm')
            ->setContents([
                self::local(ComponentEnum::LABEL)
                    ->setContent($label)
                    ->setAttribute('for', $id)
                    ->setTheme('type', 'note'),
                $control,
            ]);
    }
}
