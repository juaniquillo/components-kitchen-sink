<?php

declare(strict_types=1);

namespace App\Components\Groups\Flux;

use App\Components\Contracts\Component;
use App\Components\Options\ContainerOptions;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;
use Juaniquillo\FluxBackendComponents\Factories\FluxLocalThemeComponentFactory;
use Juaniquillo\FluxBackendComponents\FluxComponentEnum;

class FluxUIFileInputs implements Component
{
    use IsGroup;

    const NAME = 'Flux UI Inputs';

    public function items(): array
    {
        return [
            self::textInput(),
            self::emailInput(),
            self::passwordInput(),
            self::numberInput(),
            self::fileInput(),
            self::fileInputMultiple(),
            self::selectInput(),
            self::checkboxInput(),
            self::radioInput(),
            self::textareaInput(),
        ];
    }

    public function options(): GroupOptions
    {
        return new GroupOptions(
            container: new ContainerOptions(flexColumn: true),
        );
    }

    public static function textInput(): BackendComponent
    {
        return FluxLocalThemeComponentFactory::make(FluxComponentEnum::TEXT_INPUT)
            ->setAttributes([
                'type' => 'text',
                'placeholder' => 'Enter your name',
            ]);
    }

    public static function emailInput(): BackendComponent
    {
        return FluxLocalThemeComponentFactory::make(FluxComponentEnum::TEXT_INPUT)
            ->setAttributes([
                'type' => 'email',
                'placeholder' => 'you@example.com',
            ]);
    }

    public static function passwordInput(): BackendComponent
    {
        return FluxLocalThemeComponentFactory::make(FluxComponentEnum::TEXT_INPUT)
            ->setAttributes([
                'type' => 'password',
                'placeholder' => 'Enter password',
            ]);
    }

    public static function numberInput(): BackendComponent
    {
        return FluxLocalThemeComponentFactory::make(FluxComponentEnum::TEXT_INPUT)
            ->setAttributes([
                'type' => 'number',
                'placeholder' => '0',
            ]);
    }

    public static function fileInput(): BackendComponent
    {
        return FluxLocalThemeComponentFactory::make(FluxComponentEnum::TEXT_FILE)
            ->setAttribute('name', 'avatar');
    }

    public static function fileInputMultiple(): BackendComponent
    {
        return FluxLocalThemeComponentFactory::make(FluxComponentEnum::TEXT_FILE)
            ->setAttributes([
                'name' => 'documents',
                'multiple' => 1,
            ]);
    }

    public static function selectInput(): BackendComponent
    {
        return FluxLocalThemeComponentFactory::make(FluxComponentEnum::SELECT)
            ->setContents([
                FluxLocalThemeComponentFactory::make(FluxComponentEnum::OPTION)
                    ->setAttribute('value', '')
                    ->setContent('Select a role'),
                FluxLocalThemeComponentFactory::make(FluxComponentEnum::OPTION)
                    ->setAttribute('value', 'admin')
                    ->setContent('Admin'),
                FluxLocalThemeComponentFactory::make(FluxComponentEnum::OPTION)
                    ->setAttribute('value', 'editor')
                    ->setContent('Editor'),
                FluxLocalThemeComponentFactory::make(FluxComponentEnum::OPTION)
                    ->setAttribute('value', 'viewer')
                    ->setContent('Viewer'),
            ]);
    }

    public static function checkboxInput(): BackendComponent
    {
        return FluxLocalThemeComponentFactory::make(FluxComponentEnum::CHECKBOX)
            ->setAttributes([
                'label' => 'Accept terms and conditions',
            ]);
    }

    public static function radioInput(): BackendComponent
    {
        return FluxLocalThemeComponentFactory::make(FluxComponentEnum::RADIO)
            ->setAttributes([
                'label' => 'Option A',
                'value' => 'a',
            ]);
    }

    public static function textareaInput(): BackendComponent
    {
        return FluxLocalThemeComponentFactory::make(FluxComponentEnum::TEXTAREA)
            ->setAttributes([
                'placeholder' => 'Write your message here...',
                'rows' => 4,
            ]);
    }
}
