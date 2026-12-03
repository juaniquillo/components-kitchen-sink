# Design System

[← Back to the README](../README.md) · [Component library](components.md)

A small design system is showcased at `/design-system`, separate from the component kitchen sink. It is a package, `juaniquillo/backend-design-system` (0.6.0, installed from Packagist). The package owns the `Design` value object, the theme managers, the components (including `Stat` with its `Trend` direction), the key enums, a `design-system:lint` theme checker, and three bundled designs — `base` (light only), `base-dark` (dark only) and `base-dual` (adaptive). On top of them this app owns two designs of its own, both adaptive and scaffolded with `design-system:make-theme`: `soft`, an indigo-and-rounded look, and `classic`, a slate dashboard look with navy actions — both kept under `resources/views/backend-design-system/`, so the gallery compares the reference look with real application themes. `/design-system/{design}` switches looks (unknown keys 404), so each design gets a linkable page.

A design is a key, a label, a dark mode and a theme manager, and the manager owns the folder — which is what lets a bundled design read from the package while an application design reads from `resources/views`. The provider binds one `Design` from `backend-design-system.default` and throws on an unknown key rather than rendering the wrong look. An explicit `Design` argument wins per call. The gallery needs a design other than the default, so its route validates the key, sets the config default and forgets the resolved binding before resolving it again.

Theme groups follow two rules: a **look** variant is a complete appearance, while a **state** variant (`disabled`, `loading`, `current`) carries only the affordance and is appended by the component — so a theme never needs a `primary-disabled` for every combination, and the package fails a state variant that carries colors. Sizes live in the component's own file as `size.*` keys, so a look can never collide with a size name. Three shared scales keep spacing, type and corners tunable per design: `space`, `text` and `radius`.

The package ships twenty-four components — `Button`, `Badge`, `Card`, `Alert`, `Input`, `Textarea`, `Select`, `Checkbox`, `Radio`, `Field`, `Label`, `Form`, `Text`, `Heading`, `Link`, `Divider`, `Stack`, `Inline`, `Accordion`, `Breadcrumb`, `ChoiceGroup`, `Table`, `Tabs` and `Dialog` — and the gallery exercises every one of them. `Tabs` and `Breadcrumb` accept per-item `attributes` on the generated element, and `Table` accepts `CellBag` cells plus attributed rows; the gallery demonstrates all three. `Form` builds plain HTML by default and emits `@csrf` plus the hidden `_method` field only when asked (`csrf()`, `methodInput()`).

Accessibility is part of the contract: `Field` derives an id from the input, points the label's `for` at it, gives the error `id="{id}-error"`, and sets `aria-describedby` plus `aria-invalid` on the control. `required` lives on the input (`Input::required()`, forwarded by `Field::required()`), and the visible asterisk is pure CSS (`label:has(+ input:required)::after`), so the label component never learns about it. A test walks the gallery and fails on duplicate ids or a `for` that resolves to nothing.

The gallery is a list of box classes under `App\DesignSystem\Boxes`, each holding its `NAME`, its `options()` and the components it renders for a design; `DesignSystemCollection::boxes()` holds the order. That order is visual — the page is a two-column grid — so boxes can be rearranged by moving a line. A box can also return in-context compositions through `examples()` (an `Example` is a label, a description and a closure from the active design to a component), shown below the grid in an "In a real project" section; boxes without compositions return `[]`. Each box declares its own `GroupOptions` — the same options the kitchen-sink groups use — so a box can turn flex off, sit in a column, or choose its justification and alignment without touching the view. The Dialog box shows the modal with Invoker Commands (`command="show-modal"` plus `commandfor`), so opening and closing need no JavaScript — `showModal()` brings the backdrop, focus handling and `Esc` for free. `Dialog::open()` remains for server-rendered contexts that want the layer in the document. Labels are shown inside the field components rather than in a box of their own.

Keys are enums (`Juaniquillo\BackendDesignSystem\Theme\*`): `ButtonVariant`, `BadgeVariant`, `AlertVariant`, `HeadingLevel`, plus the shared `Look`, `Size` and `State`. Components therefore take enums instead of strings, and `ThemeVariants` is the one place that knows how a key is spelled. The classes themselves stay in the `.blade.php` theme files: the bundled designs keep theirs in the package, while `soft` keeps its in `resources/views`, so only the bundled ones need Tailwind pointed at them — see below.

## Using the default classes

The bundled designs ship their Tailwind classes in `.blade.php` files inside the package. Tailwind only generates a utility it has seen, and `vendor/` is excluded from its scan, so the package views have to be added explicitly. This app does it in `resources/css/design-system.css`, the gallery's own entry:

```css
@source '../../vendor/juaniquillo/backend-design-system/resources/views/**/*.blade.php';
```

That entry imports `base.css` and is loaded by `/design-system` instead of `app.css`, so the package's theme classes never reach the rest of the site. `app.css` scans the app's own sources only; anything the gallery does not use is not downloaded by other pages.

Nothing is copied, and a package update changes the design on the next `npm run build`. With Tailwind v3, list the same path in `tailwind.config.js` under `content` instead.

The app-owned `soft` and `classic` themes need no line of their own: they sit in `resources/views`, inside the default scan.

Two alternatives, for when a theme should be app-owned:

- **Publish the bundled themes.** `php artisan vendor:publish --tag=backend-design-system-themes` (or `--tag=backend-design-system-theme-base-dual` for one design) copies them into `resources/views/backend-design-system`, inside Laravel's default scan, so no `@source` line is needed. The bundled designs still render from the package; to edit a copy, point a design at it with `path`.
- **Scaffold a theme.** `php artisan design-system:make-theme app` copies `base` to `resources/views/backend-design-system/app`, adds an `app` design with a `path` entry to `config/backend-design-system.php` (publishing that config first if it does not exist) and makes it the default. `--from`, `--dark`, `--to`, `--keep-default` and `--force` cover the rest.

Run `npm run build` after any of these. If a design loses its colours after a build, the classes never reached the scanner: check the source line or the published copy.

## Adding a component

Components belong to `juaniquillo/backend-design-system`; this app does not define its own. Adding one to the gallery is a box in `DesignSystemCollection::boxes()` plus its title in the gallery test.

A new component in the package is a class using `IsDesignComponent` plus one theme file per bundled design; the package's gates cover key parity, enum coverage and the no-colour rule for `state.*`. Slots accept strings, design components or backend components directly — `component()` is only needed when a slot has to receive a bare backend component.

## Adding a design

- **Bundled designs**: nothing to do; they are part of the package.
- **An app-owned design**: `soft` and `classic` in this repo are the worked examples. `php artisan design-system:make-theme <key> --from=base-dual --keep-default` scaffolds the folder and the config entry (`--from` also decides the dark mode: `base-dual` → `adaptive`), or write the entry by hand in `config/backend-design-system.php` (`label`, `path`, `dark`), with `path` relative to `resources/`.
- **A packaged design**: a `ThemeManager` class whose constructor sets its own path, named in the config's `manager` key. Its theme files still need to reach Tailwind, through the `@source` line or a published copy.

A folder has to provide every theme group the components use. Layering (a design that only overrides what it changes) is the planned follow-up, and the reason the theme manager, not the `Design`, owns the path.

## Dashboard preview

`/design-system/dashboard` shows the `classic` design the way a project uses it: an app shell with a sidebar (a native-dialog side sheet on mobile), a top strip, breadcrumb, title with actions that open a native-dialog invoice form, an overdue notice, four KPI cards, a revenue-by-month bar chart with native tooltips beside a revenue-by-channel donut with a legend, an invoices card with a filter toolbar, keyboard-navigable tabs (including an empty-state panel) and pagination, and an invite form — all package components plus SVG charts (`App\DesignSystem\Examples\Chart`), composed in `App\DesignSystem\Examples\Dashboard`. The `classic` and `soft` designs paint the charts from their own `chart` theme; bundled designs fall back to `currentColor`. The invite and new-invoice forms post to real dashboard routes that validate and redirect back with a flash notice, so the demo never hits a 405.

`/design-system/landing` promotes the same fictional product as a campaign page: no navigation bar, just a hero with a product preview that pairs the revenue bars with the channel donut in two cards like the dashboard, a proof band with generated customer logo masks beside their wordmarks between hairlines — each client in its own colour and voice from the type theme — three feature cards with brand-tinted glyphs, monthly/yearly pricing with a billing toggle that flips every card's caption and compares the Team figures, a five-question `Accordion` FAQ, a newsletter section with a form that validates and redirects back to its anchor with a flash, showing errors inline with the typed value preserved, and a footer with the single outbound link (`https://example.com`). Composed in `App\DesignSystem\Examples\Landing`, linked from the gallery next to the dashboard. The customer marks live in `App\DesignSystem\ClientLogos`, built by `php artisan logos:build` like the brand mark.

Both examples share one sticky header (`components/example-header.blade.php`, styled in `shared.css`): gallery link, design switcher and theme switch on a translucent zinc surface in both modes. Designs switch in place on either page; `/design-system/{design}` paths work directly and unknown keys 404 through the shared `App\DesignSystem\DesignSwitch::resolve()`, so both pages stay in step. The pages render in the bare `canvas` layout instead of the site nav, so they read like apps rather than pages inside the kitchen sink. It defaults to `classic` while the gallery defaults to `base`. Both layouts scroll smoothly to anchors and honour reduced motion (`motion-reduce:scroll-auto`).

## Brand

Acme Studio has a real brand, owned entirely by the app — no package changes. The mark is three ascending bars drawn with the SVG package and generated into `public/brand/acme-mark.svg` by `php artisan brand:build` (`App\DesignSystem\Brand`, byte-compare tested against drift). It paints through a `brand` theme group in the app's Tailwind theme folder, so it follows the surrounding text colour in every design, light and dark — the same mask trick as the nav icons, but resolved through a theme file instead of `shared.css`.

The palette is a teal scale defined once as `--color-brand-*` tokens in `base.css`'s `@theme` (which also hands them to the builder canvas). The rule the examples follow: **components stay design-driven, pages wear the brand.** The dashboard only swaps its badge for the lockup (`Brand::lockup()`, shared with the landing hero and footer); the landing — a promo page — expresses the brand at the page level through the theme group: the hero wash band, the teal CTAs, the footer accent. Switch designs and the system re-themes around a constant brand, which is how the tokens are meant to be used.

The site itself is a second brand, kept strictly separate: a tap mark (`App\DesignSystem\SiteMark`, built by `php artisan sink:build` into `public/site/`) and an amber `--color-sink-*` scale with its own `site` theme group drive the home page lockup and CTA. Acme's teal never appears there, and the sink's amber never appears in the examples — deleting either group would leave the other untouched.

## Component groups

Every gallery box and every kitchen-sink group implements `App\Showcase\Contracts\Group`: a name, layout options, renderable items and optional in-context examples. Design-system boxes carry a `Design` from construction, so `items()` needs no arguments; kitchen-sink groups keep their static API behind the `ComponentGroup` adapter. Either side renders through the same `x-box` partial, so a new group is one implementation plus one collection entry — no view changes.

## Typography

Type is brand, not design: the families live in one portable file, `resources/css/typography.css`, and the layouts apply them. `--font-sans` and `--font-display` (Sora, with Instrument Sans as its fallback) sit in `base.css`'s `@theme` next to the brand colours; the type layer sets `body` to sans and all six heading levels to display in `@layer base`, so components inherit and stay ignorant. Designs own only scale, weight and colour — `heading.blade.php` is untouched. Both layouts load the families through `partials/fonts.blade.php` (Bunny: Instrument Sans 400/500/600, Sora 600/700), which also fixes the canvas pages — they previously loaded no font at all and fell back to the system stack. The site chrome keeps its literal Instrument Sans stack in `shared.css`, so the Bootstrap and Slate pages render identically without `@theme` variables.

## Hierarchy

Type scale is design-owned and laddered: display H1/H2 carry the page (`text-4xl` → `lg:text-5xl` with tight tracking), H3/H4 title cards, H5/H6 are uppercase kickers. The shared `type` theme group in the app's Tailwind folder voices the rest — `eyebrow` labels sections, `lead` opens them, `price` closes them — resolved through the group like the brand paint, so no view hardcodes it. One solid brand CTA per section; everything else is a ghost button or a link. Card bodies centre in the leftover row space through `my-auto` (auto margins on the flex item, safe for tables and forms; never `display: flex` on the shared variant), while `mt-auto` footers stay pinned. Bundled designs keep the old flat ladder until the package ports it.

The preview surface follows the design: `App\DesignSystem\DesignCanvas` maps a design key to a page background (`classic` previews on slate so its cards sit on a matching surface, the rest keep zinc). An `Example` can also name its own surface through `$canvas`; the six current ones inherit the design's.
