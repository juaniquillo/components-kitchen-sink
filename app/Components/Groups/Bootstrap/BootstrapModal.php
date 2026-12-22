<?php

declare(strict_types=1);

namespace App\Components\Groups\Bootstrap;

use App\Components\Contracts\Component;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\Factories\ComponentFactory;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

class BootstrapModal implements Component
{
    use IsGroup;

    public const NAME = 'Bootstrap Modals';

    public function options(): GroupOptions
    {
        return new GroupOptions;
    }

    /** @return array<array-key, mixed> */
    public function items(): array
    {
        return [
            'Default modal' => self::default(),
            'Centered modal' => self::centered(),
            'Scrollable modal' => self::scrollable(),
            'Modal sizes' => self::sizes(),
            'Static backdrop' => self::staticBackdrop(),
            'Fullscreen modal' => self::fullscreen(),
        ];
    }

    public static function default(): BackendComponent
    {
        return self::stack(...self::pair(
            trigger: 'Launch demo modal',
            id: 'bootstrap-modal-default',
            title: 'Modal title',
            body: ['Modal body text goes here.'],
        ));
    }

    public static function centered(): BackendComponent
    {
        return self::stack(...self::pair(
            trigger: 'Launch centered modal',
            id: 'bootstrap-modal-centered',
            title: 'Centered modal',
            body: ['This modal is vertically centered in the viewport.'],
            dialogClasses: 'modal-dialog-centered',
        ));
    }

    public static function scrollable(): BackendComponent
    {
        return self::stack(...self::pair(
            trigger: 'Launch scrollable modal',
            id: 'bootstrap-modal-scrollable',
            title: 'Scrollable modal',
            body: [
                'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
                'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
                'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
                'Nam libero tempore.',
                'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit.',
                'Quis autem vel eum iure.',
                'At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita distinctio.',
                'Temporibus autem quibusdam.',
                'Itaque earum rerum hic tenetur a sapiente delectus, ut aut reiciendis voluptatibus maiores alias consequatur aut perferendis doloribus asperiores repellat. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.',
                'Neque porro quisquam est.',
                'Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur? Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur.',
                'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
            ],
            dialogClasses: 'modal-dialog-centered modal-dialog-scrollable',
        ));
    }

    public static function sizes(): BackendComponent
    {
        $contents = [];

        $cases = [
            ['Launch small modal', 'bootstrap-modal-sm', 'Small modal', 'modal-sm'],
            ['Launch default modal', 'bootstrap-modal-md', 'Default modal', ''],
            ['Launch large modal', 'bootstrap-modal-lg', 'Large modal', 'modal-lg'],
            ['Launch extra large modal', 'bootstrap-modal-xl', 'Extra large modal', 'modal-xl'],
        ];

        foreach ($cases as [$trigger, $id, $title, $dialogClass]) {
            $contents = [...$contents, ...self::pair(
                trigger: $trigger,
                id: $id,
                title: $title,
                body: ['This modal demonstrates the '.($dialogClass === '' ? 'default' : str_replace('modal-', '', $dialogClass)).' modal size.'],
                dialogClasses: $dialogClass,
            )];
        }

        return self::stack(...$contents);
    }

    public static function staticBackdrop(): BackendComponent
    {
        return self::stack(...self::pair(
            trigger: 'Launch static backdrop modal',
            id: 'bootstrap-modal-static',
            title: 'Static backdrop',
            body: ['This modal will not close when clicking outside it or pressing Escape.'],
            modalAttributes: [
                'data-bs-backdrop' => 'static',
                'data-bs-keyboard' => 'false',
            ],
            action: 'Understood',
        ));
    }

    public static function fullscreen(): BackendComponent
    {
        return self::stack(...self::pair(
            trigger: 'Launch fullscreen modal',
            id: 'bootstrap-modal-fullscreen',
            title: 'Fullscreen modal',
            body: ['This modal fills the entire viewport.'],
            dialogClasses: 'modal-fullscreen',
            action: 'Understood',
        ));
    }

    private static function trigger(string $label, string $target): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::BUTTON)
            ->setContent($label)
            ->setAttributes([
                'type' => 'button',
                'class' => 'btn btn-primary',
                'data-bs-toggle' => 'modal',
                'data-bs-target' => '#'.$target,
            ]);
    }

    /**
     * @param  array<int, string>  $body
     * @param  array<string, string>  $modalAttributes
     */
    private static function modal(
        string $id,
        string $title,
        array $body,
        string $dialogClasses = '',
        array $modalAttributes = [],
        string $action = 'Save changes',
    ): BackendComponent {
        $titleId = $id.'-title';

        $text = [];

        foreach ($body as $line) {
            $text[] = ComponentFactory::make(ComponentEnum::PARAGRAPH)
                ->setContent($line);
        }

        $close = ComponentFactory::make(ComponentEnum::BUTTON)
            ->setAttributes([
                'type' => 'button',
                'class' => 'btn-close',
                'data-bs-dismiss' => 'modal',
                'aria-label' => 'Close',
            ]);

        $footerClose = ComponentFactory::make(ComponentEnum::BUTTON)
            ->setContent('Close')
            ->setAttributes([
                'type' => 'button',
                'class' => 'btn btn-secondary',
                'data-bs-dismiss' => 'modal',
            ]);

        $actionButton = ComponentFactory::make(ComponentEnum::BUTTON)
            ->setContent($action)
            ->setAttributes([
                'type' => 'button',
                'class' => 'btn btn-primary',
            ]);

        return ComponentFactory::make(ComponentEnum::DIV)
            ->setAttributes([
                'class' => 'modal fade',
                'id' => $id,
                'tabindex' => '-1',
                'aria-labelledby' => $titleId,
                'aria-hidden' => 'true',
                ...$modalAttributes,
            ])
            ->setContent(
                ComponentFactory::make(ComponentEnum::DIV)
                    ->setAttribute('class', trim('modal-dialog '.$dialogClasses))
                    ->setContent(
                        ComponentFactory::make(ComponentEnum::DIV)
                            ->setAttribute('class', 'modal-content')
                            ->setContents([
                                ComponentFactory::make(ComponentEnum::DIV)
                                    ->setAttribute('class', 'modal-header')
                                    ->setContents([
                                        ComponentFactory::make(ComponentEnum::H1)
                                            ->setContent($title)
                                            ->setAttributes([
                                                'class' => 'modal-title fs-5',
                                                'id' => $titleId,
                                            ]),
                                        $close,
                                    ]),
                                ComponentFactory::make(ComponentEnum::DIV)
                                    ->setAttribute('class', 'modal-body')
                                    ->setContents($text),
                                ComponentFactory::make(ComponentEnum::DIV)
                                    ->setAttribute('class', 'modal-footer')
                                    ->setContents([$footerClose, $actionButton]),
                            ])
                    )
            );
    }

    /**
     * @param  array<int, string>  $body
     * @param  array<string, string>  $modalAttributes
     * @return array{0: BackendComponent, 1: BackendComponent}
     */
    private static function pair(
        string $trigger,
        string $id,
        string $title,
        array $body,
        string $dialogClasses = '',
        array $modalAttributes = [],
        string $action = 'Save changes',
    ): array {
        return [
            self::trigger($trigger, $id),
            self::modal($id, $title, $body, $dialogClasses, $modalAttributes, $action),
        ];
    }

    private static function stack(BackendComponent ...$contents): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::COLLECTION)
            ->setContents($contents);
    }
}
