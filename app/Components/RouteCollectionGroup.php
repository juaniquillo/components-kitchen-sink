<?php

declare(strict_types=1);

namespace App\Components;

use App\Components\Groups\BackendComponent\BackendAlerts;
use App\Components\Groups\BackendComponent\BackendBadges;
use App\Components\Groups\BackendComponent\BackendButtons;
use App\Components\Groups\BackendComponent\BackendCards;
use App\Components\Groups\BackendComponent\BackendDetails;
use App\Components\Groups\BackendComponent\BackendForms;
use App\Components\Groups\BackendComponent\BackendLists;
use App\Components\Groups\BackendComponent\BackendLocalTheme;
use App\Components\Groups\BackendComponent\BackendModals;
use App\Components\Groups\BackendComponent\BackendTables;
use App\Components\Groups\BackendComponent\BackendTypography;
use App\Components\Groups\Bootstrap\BootstrapBadge;
use App\Components\Groups\Bootstrap\BootstrapButton;
use App\Components\Groups\Bootstrap\BootstrapCard;
use App\Components\Groups\Bootstrap\BootstrapCarousel;
use App\Components\Groups\Bootstrap\BootstrapModal;
use App\Components\Groups\Bootstrap\BootstrapTables;
use App\Components\Groups\Flux\FluxUIBadges;
use App\Components\Groups\Flux\FluxUIButtons;
use App\Components\Groups\Flux\FluxUICards;
use App\Components\Groups\Flux\FluxUIFileInputs;
use App\Components\Groups\Flux\FluxUIModals;
use App\Components\Groups\Flux\FluxUISkeletons;
use App\Components\Groups\Flux\FluxUITables;
use App\Components\Groups\Slate\SlateAccordion;
use App\Components\Groups\Slate\SlateButtons;
use App\Components\Groups\Slate\SlateCarousel;
use App\Components\Groups\Slate\SlateDialog;
use App\Components\Groups\Slate\SlateDropDownMenu;
use App\Components\Groups\Slate\SlateTables;
use App\Components\Groups\Slate\SlateTabs;
use App\Components\Groups\Svg\SvgBasicShapes;
use App\Components\Groups\Svg\SvgBrandIcons;
use App\Components\Groups\Svg\SvgMedia;
use App\Components\Groups\Svg\SvgPaint;
use App\Components\Groups\Svg\SvgPaths;
use App\Components\Groups\Svg\SvgReuse;
use App\Components\Groups\Svg\SvgThemedIcons;
use App\Components\Groups\Wirekit\WirekitAccordions;
use App\Components\Groups\Wirekit\WirekitBadges;
use App\Components\Groups\Wirekit\WirekitButtons;
use App\Components\Groups\Wirekit\WirekitCards;
use App\Components\Groups\Wirekit\WirekitDrawers;
use App\Components\Groups\Wirekit\WirekitForms;
use App\Components\Groups\Wirekit\WirekitModals;
use App\Components\Groups\Wirekit\WirekitTables;
use App\Components\Groups\Wirekit\WirekitTabs;
use App\Menu\Concerns\Links;

class RouteCollectionGroup
{
    use Links;

    public static function get(string $group): ?array
    {
        return self::list()[$group] ?? null;
    }

    /** @return array<
     * string,
     * array{
     *   name: string,
     *   components: ComponentCollection,
     *   assets: array<string>
     * }> */
    public static function list(): array
    {
        return [
            'backend-component' => [
                'name' => 'Backend Components',
                'components' => ComponentCollection::make()->addComponents([
                    new BackendButtons,
                    new BackendBadges,
                    new BackendAlerts,
                    new BackendCards,
                    new BackendForms,
                    new BackendLists,
                    new BackendLocalTheme,
                    new BackendTypography,
                    new BackendModals,
                    new BackendDetails,
                    new BackendTables,
                ]),
                'assets' => [],
            ],
            'flux' => [
                'name' => 'Flux UI',
                'components' => ComponentCollection::make()->addComponents([
                    new FluxUIButtons,
                    new FluxUIModals,
                    new FluxUIBadges,
                    new FluxUISkeletons,
                    new FluxUICards,
                    new FluxUITables,
                    new FluxUIFileInputs,
                ]),
                'assets' => [],
            ],
            'bootstrap' => [
                'name' => 'Bootstrap',
                'components' => ComponentCollection::make()->addComponents([
                    new BootstrapButton,
                    new BootstrapBadge,
                    new BootstrapCard,
                    new BootstrapCarousel,
                    new BootstrapModal,
                    new BootstrapTables,
                ]),
                'assets' => ['resources/sass/bootstrap.scss', 'resources/js/bootstrap.js'],
            ],
            'slate' => [
                'name' => 'Slate',
                'components' => ComponentCollection::make()->addComponents([
                    new SlateDialog,
                    new SlateTabs,
                    new SlateDropDownMenu,
                    new SlateButtons,
                    new SlateCarousel,
                    new SlateTables,
                    new SlateAccordion,
                ]),
                'assets' => ['resources/css/slate.css'],
            ],
            'wirekit' => [
                'name' => 'WireKit',
                'components' => ComponentCollection::make()->addComponents([
                    new WirekitButtons,
                    new WirekitBadges,
                    new WirekitModals,
                    new WirekitCards,
                    new WirekitForms,
                    new WirekitDrawers,
                    new WirekitTabs,
                    new WirekitAccordions,
                    new WirekitTables,
                ]),
                'assets' => [],
            ],
            'svg' => [
                'name' => 'SVG Backend Components',
                'components' => ComponentCollection::make()->addComponents([
                    new SvgPaths,
                    new SvgPaint,
                    new SvgReuse,
                    new SvgBasicShapes,
                    new SvgMedia,
                    new SvgThemedIcons,
                    new SvgBrandIcons,
                ]),
                'assets' => [],
            ],
        ];
    }

    /** @return array<array{key: string, name: string, route: string}> */
    public static function items(): array
    {
        $items = [];

        foreach (self::list() as $name => $route) {

            $items[] = [
                'key' => $name,
                'name' => $route['name'],
                'route' => route('components', ['group' => $name]),
            ];
        }

        return $items;
    }
}
