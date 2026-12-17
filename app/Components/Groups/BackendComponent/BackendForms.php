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
use Juaniquillo\BackendComponents\Factories\ComponentFactory;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

class BackendForms implements Component
{
    use IsGroup;

    public const NAME = 'Backend Forms';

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
            self::login(),
            self::profile(),
            self::controls(),
            self::disabled(),
        ];
    }

    public static function login(): BackendComponent
    {
        return self::form(
            self::textField(ComponentEnum::EMAIL_INPUT, 'login-email', 'Email', [
                'type' => 'email',
                'placeholder' => 'you@example.com',
                'required' => 'required',
            ]),
            self::textField(ComponentEnum::PASSWORD_INPUT, 'login-password', 'Password', [
                'placeholder' => 'Enter your password',
                'required' => 'required',
            ]),
            self::checkboxField('login-remember', 'Remember me'),
            self::actions(
                self::button('Sign in', 'default', 'submit'),
                self::button('Reset', 'secondary', 'reset'),
            ),
        );
    }

    public static function profile(): BackendComponent
    {
        return self::form(
            self::textField(ComponentEnum::TEXT_INPUT, 'profile-name', 'Full name', [
                'placeholder' => 'Ada Lovelace',
            ]),
            self::textField(ComponentEnum::EMAIL_INPUT, 'profile-email', 'Email', [
                'type' => 'email',
                'placeholder' => 'ada@example.com',
            ]),
            self::selectField('profile-country', 'Country', [
                'es' => 'Spain',
                'fr' => 'France',
                'de' => 'Germany',
            ], [
                'required' => 'required',
            ]),
            self::textareaField('profile-bio', 'Bio', [
                'placeholder' => 'Tell us about yourself',
                'rows' => '3',
            ]),
            self::radioGroup('Plan', 'profile-plan', [
                ['profile-plan-free', 'Free'],
                ['profile-plan-pro', 'Pro'],
            ]),
            self::checkboxField('profile-updates', 'Product updates'),
            self::actions(
                self::button('Save changes', 'default', 'submit'),
                self::button('Cancel', 'secondary', 'reset'),
            ),
        );
    }

    public static function controls(): BackendComponent
    {
        $fields = ComponentFactory::make(ComponentEnum::DIV)
            ->setThemes([
                'display' => 'flex',
                'flex' => ['row', 'wrap', 'gap-md'],
            ])
            ->setContents([
                self::textField(ComponentEnum::TEXT_INPUT, 'controls-text', 'Text', [
                    'placeholder' => 'Placeholder',
                ]),
                self::textField(ComponentEnum::EMAIL_INPUT, 'controls-email', 'Email', [
                    'type' => 'email',
                    'placeholder' => 'you@example.com',
                ]),
                self::textField(ComponentEnum::PASSWORD_INPUT, 'controls-password', 'Password', [
                    'placeholder' => 'Password',
                ]),
                self::textField(ComponentEnum::NUMBER_INPUT, 'controls-number', 'Number', [
                    'placeholder' => '42',
                ]),
                self::selectField('controls-country', 'Select', [
                    'es' => 'Spain',
                    'fr' => 'France',
                ]),
                self::textareaField('controls-notes', 'Textarea', [
                    'placeholder' => 'Write a message',
                ]),
                self::checkboxField('controls-terms', 'Checkbox'),
                self::checkboxField('controls-disabled', 'Disabled checkbox', [
                    'disabled' => 'disabled',
                ]),
            ]);

        return self::form(
            $fields,
            self::actions(
                self::button('Submit', 'default', 'submit'),
            ),
        );
    }

    public static function disabled(): BackendComponent
    {
        return self::form(
            self::textField(ComponentEnum::EMAIL_INPUT, 'disabled-email', 'Email', [
                'type' => 'email',
                'placeholder' => 'Disabled input',
                'disabled' => 'disabled',
            ]),
            self::textareaField('disabled-bio', 'Bio', [
                'placeholder' => 'Disabled textarea',
                'disabled' => 'disabled',
            ]),
            self::checkboxField('disabled-checkbox', 'Disabled checkbox', [
                'disabled' => 'disabled',
            ]),
            self::actions(
                self::button('Disabled action', 'default', 'submit', [
                    'disabled' => 'disabled',
                ]),
            ),
        );
    }

    private static function form(BackendComponent ...$contents): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::FORM)
            ->setAttribute('action', '#')
            ->setAttribute('method', 'get')
            ->setSetting('disable_csrf', true)
            ->setSetting('disable_method_input', true)
            ->setThemes([
                'display' => 'flex',
                'flex' => ['col', 'gap-sm'],
                'padding' => 'sm',
            ])
            ->setContents($contents);
    }

    /**
     * @param  array<string, string>  $attributes
     */
    private static function textField(ComponentEnum $type, string $id, string $label, array $attributes = []): BackendComponent
    {
        $control = ComponentFactory::make($type)
            ->setAttribute('id', $id)
            ->setAttribute('name', $id)
            ->setThemes([
                'inputs' => ['text', 'text-dark'],
            ])
            ->setAttributes($attributes);

        return self::field($label, $control, $id);
    }

    /**
     * @param  array<string, string>  $options
     * @param  array<string, string>  $attributes
     */
    private static function selectField(string $id, string $label, array $options, array $attributes = []): BackendComponent
    {
        $select = ComponentFactory::make(ComponentEnum::SELECT)
            ->setAttribute('id', $id)
            ->setAttribute('name', $id)
            ->setThemes([
                'inputs' => ['text', 'text-dark'],
            ])
            ->setAttributes($attributes);

        foreach ($options as $value => $text) {
            $select->setContent(
                ComponentFactory::make(ComponentEnum::OPTION)
                    ->setAttribute('value', $value)
                    ->setContent($text)
            );
        }

        return self::field($label, $select, $id);
    }

    /**
     * @param  array<string, string>  $attributes
     */
    private static function textareaField(string $id, string $label, array $attributes = []): BackendComponent
    {
        $control = ComponentFactory::make(ComponentEnum::TEXTAREA)
            ->setAttribute('id', $id)
            ->setAttribute('name', $id)
            ->setThemes([
                'inputs' => ['textarea', 'textarea-dark'],
            ])
            ->setAttributes($attributes);

        return self::field($label, $control, $id);
    }

    /**
     * @param  array<string, string>  $attributes
     */
    private static function checkboxField(string $id, string $label, array $attributes = []): BackendComponent
    {
        $checkbox = ComponentFactory::make(ComponentEnum::CHECKBOX_INPUT)
            ->setAttribute('id', $id)
            ->setAttribute('name', $id)
            ->setAttribute('value', '1')
            ->setThemes([
                'inputs' => ['checkbox', 'checkbox-dark'],
            ])
            ->setAttributes($attributes);

        $text = ComponentFactory::make(ComponentEnum::LABEL)
            ->setContent($label)
            ->setAttribute('for', $id)
            ->setThemes([
                'text' => 'sm',
                'color' => ['default', 'default-dark'],
            ]);

        return ComponentFactory::make(ComponentEnum::DIV)
            ->setThemes([
                'display' => 'flex',
                'flex' => ['items-center', 'gap-sm'],
                'margin' => 'bottom-sm',
            ])
            ->setContents([$checkbox, $text]);
    }

    /**
     * @param  array<int, array{0: string, 1: string}>  $choices
     */
    private static function radioGroup(string $legend, string $name, array $choices): BackendComponent
    {
        $options = [];

        foreach ($choices as [$id, $label]) {
            $radio = ComponentFactory::make(ComponentEnum::RADIO_INPUT)
                ->setAttribute('id', $id)
                ->setAttribute('name', $name)
                ->setAttribute('value', $id)
                ->setThemes([
                    'inputs' => ['radio', 'radio-dark'],
                ]);

            $text = ComponentFactory::make(ComponentEnum::LABEL)
                ->setContent($label)
                ->setAttribute('for', $id)
                ->setThemes([
                    'text' => 'sm',
                    'color' => ['default', 'default-dark'],
                ]);

            $options[] = ComponentFactory::make(ComponentEnum::DIV)
                ->setThemes([
                    'display' => 'flex',
                    'flex' => ['items-center', 'gap-sm'],
                    'margin' => 'bottom-xs',
                ])
                ->setContents([$radio, $text]);
        }

        $legendComponent = ComponentFactory::make(ComponentEnum::LEGEND)
            ->setContent($legend)
            ->setThemes([
                'font' => 'medium',
                'text' => 'sm',
                'color' => ['default', 'default-dark'],
                'margin' => 'bottom-xs',
            ]);

        return ComponentFactory::make(ComponentEnum::FIELDSET)
            ->setThemes([
                'margin' => 'bottom-sm',
            ])
            ->setContents([$legendComponent, ...$options]);
    }

    private static function field(string $label, BackendComponent $control, string $for): BackendComponent
    {
        $labelComponent = ComponentFactory::make(ComponentEnum::LABEL)
            ->setContent($label)
            ->setAttribute('for', $for)
            ->setThemes([
                'font' => 'medium',
                'text' => 'sm',
                'color' => ['default', 'default-dark'],
                'margin' => 'bottom-xs',
            ]);

        return ComponentFactory::make(ComponentEnum::DIV)
            ->setThemes([
                'margin' => 'bottom-sm',
            ])
            ->setContents([$labelComponent, $control]);
    }

    private static function actions(BackendComponent ...$buttons): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::DIV)
            ->setThemes([
                'display' => 'flex',
                'flex' => ['items-center', 'gap-sm'],
            ])
            ->setContents($buttons);
    }

    /**
     * @param  array<string, string>  $attributes
     */
    private static function button(string $label, string $action, string $type = 'button', array $attributes = []): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::BUTTON)
            ->setContent($label)
            ->setAttribute('type', $type)
            ->setThemes([
                'action' => $action,
                'padding' => 'button',
                'color' => 'light',
            ])
            ->setAttributes($attributes);
    }
}
