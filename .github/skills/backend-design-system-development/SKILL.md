---
name: backend-design-system-development
description: Build Laravel UIs with juaniquillo/backend-design-system. Use when creating or changing Blade views, forms, buttons, alerts, cards or other UI with the package's PHP components, choosing a design, publishing Tailwind theme files, or adding a custom design or theme.
---

# Backend Design System

Use the package's PHP components instead of hand-written HTML. Components are fluent,
implement `Htmlable`, and get every Tailwind class from the active design's theme files.

## When to use this skill

Use it when the task involves:

- buttons, badges, cards, alerts or labels in a Blade view;
- forms, fields, inputs, textareas, selects, checkboxes or radios;
- choosing or switching the active design;
- publishing or editing theme files;
- adding a custom design for Tailwind;
- fixing markup, accessibility attributes or missing styles in a UI built with the package.

Do not edit files under `vendor/`. Application designs and theme files belong in
`resources/views`; configuration belongs in `config/backend-design-system.php`.

## Setup

```bash
composer require juaniquillo/backend-design-system

# Independent publish tags
php artisan vendor:publish --tag=backend-design-system-config
php artisan vendor:publish --tag=backend-design-system-themes
php artisan vendor:publish --tag=backend-design-system-theme-base
```

The provider is auto-discovered. The config defaults work without publishing it.
Publishing the themes is what lets Tailwind scan the bundled classes. Use the
`backend-design-system-theme-{base,base-dark,base-dual}` tag to publish a single design.

## Core rules

1. Build UI with component objects, not raw HTML.
2. Use the variant and size enums; never pass raw strings for looks.
3. Let `make()` resolve the bound design. Pass a `Design` only to override it.
4. Pass design components into slots directly; `component()` is only needed when a
   slot must receive a bare backend component.
5. Use `attributes()` for extra HTML or Livewire attributes, not for styling.
6. Put Tailwind classes in theme files, not in component calls.
7. Keep form controls inside `Field` when they need labels or error wiring.
8. Use `Alert::live()` only for alerts that appear after page load.

## Quick start

```php
use Juaniquillo\BackendDesignSystem\Components\Button;
use Juaniquillo\BackendDesignSystem\Theme\Size;

echo Button::make()
    ->label('Save changes')
    ->variant(Button::PRIMARY)
    ->size(Size::Lg);
```

In Blade, echo the object directly:

```blade
{{ Button::make()->label('Save changes')->variant(Button::PRIMARY) }}
```

`Htmlable` means Blade does not escape the rendered HTML.

## Component reference

Every component has `make(?Design $design = null)` and `attributes(array $attributes)`.

| Component | Methods |
|---|---|
| `Accordion` | `summary()`, `content()`, `open(bool)` |
| `Alert` | `variant(string)`, `title()`, `body()`, `live(bool)` |
| `Badge` | `label()`, `variant(string)` |
| `Breadcrumb` | `items(array)`, `separator(string)` |
| `Button` | `label()`, `variant(string)`, `size(Size)`, `type(string)`, `disabled(bool)`, `loading(bool)` |
| `Card` | `title()`, `body()`, `footer()`, `getTitle()`, `getBody()`, `getFooter()`, `titleLevel(int\|HeadingLevel)` |
| `Checkbox` | `name()`, `value()`, `label()`, `checked(bool)`, `disabled(bool)`, `required(bool)` |
| `ChoiceGroup` | `legend(string)`, `choices(array)`, `error()`, `id(?string)` |
| `Dialog` | `title()`, `body()`, `footer()`, `getTitle()`, `getBody()`, `getFooter()`, `titleLevel(int\|HeadingLevel)`, `open(bool)`, `id(?string)` |
| `Divider` | attributes only |
| `Field` | `label()`, `input()`, `error()`, `id()`, `required(bool)` |
| `Form` | `action()`, `method()`, `fields(array)`, `actions()`, `csrf(bool)`, `methodInput(bool)` |
| `Heading` | `text(string)`, `level(int\|HeadingLevel)` |
| `Inline` | `children(array)`, `space(Size)` |
| `Input` | `type()`, `name()`, `value()`, `placeholder()`, `disabled(bool)`, `required(bool)` |
| `Label` | `text()`, `for()` |
| `Link` | `label()`, `href(string)`, `current(bool)`, `external(bool)` |
| `Radio` | `name()`, `value()`, `label()`, `checked(bool)`, `disabled(bool)`, `required(bool)` |
| `Select` | `name()`, `options(array)`, `value()`, `disabled(bool)`, `required(bool)` |
| `Stack` | `children(array)`, `space(Size)` |
| `Stat` | `label()`, `value()`, `delta(string, Trend)`, `size(Size)` |
| `Table` | `headers(array)`, `rows(array)`, `footer(array)`, `caption()`, `empty()` |
| `Tabs` | `items(array)`, `ariaLabel(string)` |
| `Text` | `text(string)`, `size(Size)`, `inline(bool)` |
| `Textarea` | `name()`, `rows(int)`, `value()`, `placeholder()`, `disabled(bool)`, `required(bool)` |

Namespaces:

```php
use Juaniquillo\BackendDesignSystem\Components\Accordion;
use Juaniquillo\BackendDesignSystem\Components\Alert;
use Juaniquillo\BackendDesignSystem\Components\Badge;
use Juaniquillo\BackendDesignSystem\Components\Breadcrumb;
use Juaniquillo\BackendDesignSystem\Components\Button;
use Juaniquillo\BackendDesignSystem\Components\Card;
use Juaniquillo\BackendDesignSystem\Components\Checkbox;
use Juaniquillo\BackendDesignSystem\Components\ChoiceGroup;
use Juaniquillo\BackendDesignSystem\Components\Dialog;
use Juaniquillo\BackendDesignSystem\Components\Divider;
use Juaniquillo\BackendDesignSystem\Components\Field;
use Juaniquillo\BackendDesignSystem\Components\Form;
use Juaniquillo\BackendDesignSystem\Components\Heading;
use Juaniquillo\BackendDesignSystem\Components\Inline;
use Juaniquillo\BackendDesignSystem\Components\Input;
use Juaniquillo\BackendDesignSystem\Components\Label;
use Juaniquillo\BackendDesignSystem\Components\Link;
use Juaniquillo\BackendDesignSystem\Components\Radio;
use Juaniquillo\BackendDesignSystem\Components\Select;
use Juaniquillo\BackendDesignSystem\Components\Stack;
use Juaniquillo\BackendDesignSystem\Components\Stat;
use Juaniquillo\BackendDesignSystem\Components\Table;
use Juaniquillo\BackendDesignSystem\Components\Tabs;
use Juaniquillo\BackendDesignSystem\Components\Text;
use Juaniquillo\BackendDesignSystem\Components\Textarea;
```

### Enums

```php
use Juaniquillo\BackendDesignSystem\Theme\HeadingLevel;
use Juaniquillo\BackendDesignSystem\Theme\Size;
use Juaniquillo\BackendDesignSystem\Theme\State;
use Juaniquillo\BackendDesignSystem\Theme\Trend;
```

Component variants are constants on the component:

| Component | Constants |
|---|---|
| `Button` | `DEFAULT`, `PRIMARY`, `SECONDARY`, `DANGER`, `GHOST` |
| `Badge` | `DEFAULT`, `SUCCESS`, `INFO`, `WARNING`, `DANGER` |
| `Alert` | `INFO`, `SUCCESS`, `WARNING`, `DANGER` |

The shared vocabularies stay enums:

| Enum | Cases |
|---|---|
| `HeadingLevel` | `H1`, `H2`, `H3`, `H4`, `H5`, `H6` |
| `Size` | `Sm`, `Md`, `Lg` |
| `State` | `Disabled`, `Loading`, `Current` |
| `Trend` | `Up`, `Down`, `Flat` |

## Common patterns

### Button

```php
Button::make()->label('Delete')->variant(Button::DANGER);
Button::make()->label('Small')->size(Size::Sm);
Button::make()->label('Disabled')->disabled();
Button::make()->label('Saving')->loading();
Button::make()->label('Submit')->type('submit');
```

`loading()` disables the button and adds `aria-busy="true"`. `type()` defaults to
`button`; set `type('submit')` for form submission.

### Badge and alert

```php
Badge::make()->label('Active')->variant(Badge::SUCCESS);

Alert::make()
    ->variant(Alert::WARNING)
    ->title('Careful')
    ->body('This action cannot be undone.')
    ->live();
```

`live()` uses `role="alert"` for warning/danger and `role="status"` for the other
variants. Do not enable it for alerts already present at page load.

### Card with a nested action

```php
Card::make()
    ->title('Billing')
    ->body('Your plan renews monthly.')
    ->footer(Button::make()->label('Manage'));
```

Slots take strings, design components or backend components, so `component()` is not
needed to nest a component. `Card::titleLevel()` defaults to 3 and is clamped to 1–6.

The bundled designs make the card a full-height column, so cards in a grid row share a
footer baseline. If the application publishes or copies a design, add
`flex h-full flex-col` to `card.container`, `my-auto` to `card.body` and `mt-auto` to
`card.footer` to match.

### Sections are backend components

`attributes()` styles the card container. To style or extend one card's title, body or
footer without changing the shared `card` theme, use the section getters:

```php
$card = Card::make()
    ->title('Revenue')
    ->body($chart)
    ->footer('Updated hourly');

$card->getBody()
    ->setAttribute('class', 'text-center')
    ->setAttribute('x-show', 'expanded');

$card->getFooter()->setTheme('card', 'body', overwrite: true);
```

`getTitle()` returns the heading for a string title and the title section for a
component title. `getBody()` and `getFooter()` always return the same instance. The
sugar methods replace content; `setContent()` on a getter appends. Empty sections are
not rendered. Call `title()` before styling `getTitle()`. `Dialog` has the same getters.

### Stats

```php
Stat::make()
    ->label('Revenue')
    ->value('$12,340')
    ->delta('12.5%', Trend::Up)
    ->size(Size::Lg);
```

`Stat` renders `<dl>`/`<dt>`/`<dd>` with the label first in the DOM and the value on
top visually. `label()` and `value()` accept a component, so a stat can carry an icon
or a badge. `Trend::Up`, `Trend::Down` and `Trend::Flat` pick the delta colour and a
visually hidden direction word, so direction never depends on colour. Compose it inside
a `Card` for a KPI grid.

### Field with a built control

```php
Field::make()
    ->label('Email')
    ->input(Input::make()->type('email')->name('email'))
    ->error('That address is already taken.')
    ->required();
```

`Field::input()` also accepts a control name, in which case it builds a text input:

```php
Field::make()->label('Email')->input('email')->required();
```

### Form

```php
Form::make()
    ->action('/subscribe')
    ->method('post')
    ->fields([
        Field::make()->label('Email')->input('email')->required(),
        Checkbox::make()->name('terms')->label('I accept the terms')->required(),
    ])
    ->actions(Button::make()->label('Subscribe')->type('submit'));
```

`Form` does not add Laravel's CSRF field or `_method` input by default. Opt in when the
application needs them:

```php
Form::make()->csrf()->methodInput();
```

For POST forms in a Laravel app, call `csrf()`; without the token Laravel rejects the
request with 419. `methodInput()` emits the hidden `_method` field needed for PUT, PATCH
and DELETE.

### Inputs, selects and textareas

```php
Input::make()->name('email')->type('email')->placeholder('you@example.com')->required();

Select::make()
    ->name('country')
    ->options(['es' => 'Spain', 'fr' => 'France'])
    ->value('es');

Textarea::make()->name('notes')->rows(3)->value('Anything we should know?');

Radio::make()->name('plan')->value('pro')->label('Pro')->checked();
```

`Select::options()` is keyed by option value.

### Text, headings, links and dividers

```php
Heading::make()->text('Billing')->level(HeadingLevel::H2);
Text::make()->text('Your plan renews monthly.')->size(Size::Sm);
Text::make()->text('Inline note')->inline();

Link::make()->label('Documentation')->href('/docs');
Link::make()->label('Documentation')->href('/docs')->current();
Link::make()->label('External')->href('https://example.com')->external();

Divider::make();
```

`Text` renders a paragraph by default and a span with `inline()`. `Heading` renders
`h1` through `h6`. Current links get `aria-current="page"`; external links get
`target` and a safe `rel`.

### Layout with Stack and Inline

```php
Stack::make()
    ->space(Size::Sm)
    ->children([
        Text::make()->text('First'),
        Text::make()->text('Second'),
    ]);

Inline::make()
    ->space(Size::Sm)
    ->children([
        Button::make()->label('Cancel'),
        Button::make()->label('Save'),
    ]);
```

### Accordion and breadcrumb

```php
Accordion::make()
    ->summary('Shipping details')
    ->content('Ships in two business days.')
    ->open();

Breadcrumb::make()->items([
    ['label' => 'Home', 'href' => '/'],
    ['label' => 'Billing', 'href' => '/billing'],
    ['label' => 'Invoices'],
]);
```

`Accordion` uses native `<details>`/`<summary>`, so no JavaScript is required. The last
breadcrumb item is the current page. `Breadcrumb::separator()` changes the glyph, and
its styling comes from the `separator` theme key.

### Tables, dialogs and tabs

```php
Table::make()
    ->caption('Team members')
    ->headers(['Name', 'Status'])
    ->rows([
        ['Alice', Badge::make()->label('Active')->variant(Badge::SUCCESS)],
    ])
    ->empty('No members found.');

Dialog::make()
    ->id('delete-account')
    ->title('Delete account')
    ->body('This action cannot be undone.')
    ->footer(Button::make()->label('Confirm'))
    ->open();

Tabs::make()->items([
    ['label' => 'General', 'href' => '/settings', 'current' => true],
    ['label' => 'Billing', 'href' => '/settings/billing'],
]);
```

`Table` renders `<th scope="col">` headers and spans its `empty()` row across all header
columns when `rows` is empty. `Dialog` renders a native `<dialog>` element and wires
`aria-labelledby` when both `id` and `title` are given. `Tabs::ariaLabel()` names the navigation landmark. Each item label accepts a component,
matching breadcrumb items.

### Choice groups

```php
ChoiceGroup::make()
    ->legend('Plan')
    ->choices([
        Radio::make()->name('plan')->value('free')->label('Free'),
        Radio::make()->name('plan')->value('pro')->label('Pro'),
    ])
    ->id('plan')
    ->error('Choose a plan.');
```

`ChoiceGroup` wraps the choices in a `<fieldset>` with a `<legend>` and wires the error
to the fieldset when an `id` is provided.

### Extra attributes

```php
Button::make()
    ->label('Save')
    ->attributes(['wire:click' => 'save', 'data-test' => 'save-button']);
```

Use `attributes()` only for HTML or Livewire behaviour. Styling belongs in themes or on
the section getters. The merge contract is stable:

- theme classes and passed classes combine, with yours first;
- calling `attributes()` twice merges the arrays, and the later value wins per key;
- two `class` values do not concatenate across calls, so pass one `class` string per
  element.

### Item attributes

`Tabs` and `Breadcrumb` accept an optional `attributes` array on each item. The
attributes land on the generated `<a>` or `<span>` after `href`, `aria-current`
and the theme, so consumer attributes win on collision. `Breadcrumb` never puts
them on the `/` separator.

```php
Tabs::make()->items([
    ['label' => 'All', 'href' => '#all', 'current' => true,
        'attributes' => ['x-on:click.prevent' => "tab = 'all'", 'data-tab' => 'all']],
]);

Breadcrumb::make()->items([
    ['label' => 'Home', 'href' => '/', 'attributes' => ['data-crumb' => 'home']],
    ['label' => 'Current'],
]);
```

`Table` accepts `CellBag` cells plus `['cells' => [...], 'attributes' => [...]]`
rows with the attributes on the `<tr>`:

```php
use Juaniquillo\BackendComponents\Utils\CellBag;

Table::make()
    ->headers(['Name', new CellBag(content: 'Role', attributes: ['data-head' => 'role'])])
    ->rows([
        ['Alice', new CellBag(content: 'Admin', attributes: ['data-cell' => 'role'])],
        ['cells' => ['Bob', 'Editor'], 'attributes' => ['data-row' => 'bob']],
    ]);
```

`CellBag` content is `int|string|BackendComponent`. A design component such as
`Badge` must go through `->component()` before it goes in a bag.

### Component labels

`Link`, `Button`, `Badge`, `Checkbox` and `Radio` labels accept a string, a
design component or a backend component. Use a component for icon + text instead
of hand-written HTML. Strings render exactly as before and are still escaped.

```php
use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\Factories\ComponentFactory;

Link::make()
    ->label(
        ComponentFactory::make(ComponentEnum::SPAN)->setContents([
            ComponentFactory::make(ComponentEnum::SPAN)->setAttribute('class', 'icon-mask'),
            ' Documentation',
        ]),
    )
    ->href('/docs');
```

## Designs

The provider binds the design selected by `backend-design-system.default`:

```php
'default' => 'base',
```

Bundled designs:

| Key | Dark mode |
|---|---|
| `base` | Light only |
| `base-dark` | Dark only |
| `base-dual` | Adaptive, with `dark:` classes |

Adaptive themes follow Tailwind's dark-mode strategy: `media` by default, or `class`/
`selector` when the application uses a theme toggle.

Resolve the active design when you need it:

```php
use Juaniquillo\BackendDesignSystem\Designs\Design;

$design = app(Design::class);
```

Override the design for one component tree by passing it to `make()`:

```php
Button::make($design)->label('Save');
```

### Custom design in the application

Create a theme folder under `resources/views` and point the config at it:

```php
'designs' => [
    'tenant' => [
        'label' => 'Tenant',
        'path' => 'views/designs/tenant',
        'dark' => 'adaptive',
    ],
],
```

`path` is resolved with `resource_path()`. The folder must contain the theme files listed
below.

### Custom packaged design

Create a manager that composes `IsThemeManager`:

```php
use Juaniquillo\BaseBackendComponent\Concerns\IsThemeManager;
use Juaniquillo\BaseBackendComponent\Contracts\ThemeManager;

final class TenantThemeManager implements ThemeManager
{
    use IsThemeManager;

    public function __construct()
    {
        $this->setDefaultPath(resource_path('views/designs/tenant'));
        $this->setThemeExtension('.blade.php');
    }
}
```

Reference it with `'manager' => TenantThemeManager::class`.

### Scaffold an application theme

The fastest way to create an editable theme is the Artisan command:

```bash
php artisan design-system:make-theme app
```

It copies the bundled `base` theme to `resources/views/backend-design-system/app`,
adds an app design with a `path` entry to the config, and makes it the default.

If no config exists, the command publishes the package config with the bundled designs.
That file becomes application-owned and does not receive new bundled entries
automatically.

If `default` is not a string literal, such as `env('DESIGN_SYSTEM_DEFAULT', 'base')`, the
command leaves it unchanged and warns; set the new design manually.

Use `--to` for a custom destination under `resources/`:

```bash
php artisan design-system:make-theme tenant --to=views/designs/tenant
```

Options:

| Option | Meaning |
|---|---|
| `--from=base` | Source: `base`, `base-dark` or `base-dual` |
| `--dark=none` | Override dark mode: `none`, `always` or `adaptive` |
| `--to=views/designs/tenant` | Destination under `resources/`; defaults to `views/backend-design-system/{name}` |
| `--keep-default` | Add the design without changing the default |
| `--force` | Overwrite an existing theme folder |

The folder is under `resources/views`, so Tailwind scans it without publishing the
bundled themes.

## Themes

Theme files are `.blade.php` files that return arrays. They are not Blade templates.

```php
<?php

use Juaniquillo\BackendDesignSystem\Components\Button;
use Juaniquillo\BackendDesignSystem\Theme\State;

return [
    Button::DEFAULT => 'border',
    Button::PRIMARY => '',
    Button::SECONDARY => '',
    Button::DANGER => 'bg-red-700 text-white hover:bg-red-800',
    Button::GHOST => '',

    'size.sm' => 'text-xs',
    'size.md' => 'text-sm',
    'size.lg' => 'text-base',

    State::Disabled->value => 'opacity-50 cursor-not-allowed',
];
```

Component variants use prefixed keys (`size.sm`, `state.disabled`). Shared scales keep
the bare tokens: `Size::Sm->value` is `sm`, and the `text` and `space` files key on
`xs`, `sm`, `md` and `lg` directly.

Required files and keys:

| File | Keys |
|---|---|
| `accordion` | `container`, `summary`, `content` |
| `alert` | `info`, `success`, `warning`, `danger`, `title`, `body` |
| `badge` | `default`, `success`, `info`, `warning`, `danger` |
| `breadcrumb` | `container`, `list`, `item`, `link`, `state.current`, `separator` |
| `button` | `default`, `primary`, `secondary`, `danger`, `ghost`, `size.sm`, `size.md`, `size.lg`, `state.disabled`, `state.loading` |
| `card` | `container`, `title`, `body`, `footer` |
| `checkbox` | `container`, `box`, `label` |
| `choice-group` | `container`, `legend`, `choices`, `error` |
| `dialog` | `container`, `title`, `body`, `footer` |
| `divider` | `default` |
| `field` | `container`, `error` |
| `form` | `container`, `actions` |
| `heading` | `h1`, `h2`, `h3`, `h4`, `h5`, `h6` |
| `inline` | `container` |
| `input` | `default`, `state.disabled` |
| `label` | `default` |
| `link` | `default`, `state.current` |
| `radio` | `container`, `box`, `label` |
| `select` | `default`, `state.disabled` |
| `stack` | `container` |
| `table` | `container`, `table`, `caption`, `head`, `header`, `body`, `row`, `cell`, `footer`, `empty` |
| `tabs` | `container`, `list`, `item`, `link`, `state.current` |
| `textarea` | `default`, `state.disabled` |
| `accent` | `default` |
| `control` | `sm`, `md`, `lg` |
| `focus` | `default` |
| `ink` | `strong`, `body`, `muted`, `faint`, `hover-strong`, `inverse`, `on-surface` |
| `line` | `default`, `strong`, `hover`, `divider`, `accent`, `control` |
| `radius` | `none`, `sm`, `md`, `lg`, `full` |
| `shadow` | `none`, `sm`, `md`, `lg`, `xl` |
| `space` | `xs`, `sm`, `md`, `lg` |
| `surface` | `raised`, `sunken`, `sunken-soft`, `hover`, `inverse`, `muted`, `hover-raised`, `hover-inverse`, `hover-muted` |
| `text` | `xs`, `sm`, `md`, `lg` |
| `weight` | `normal`, `medium`, `semibold`, `bold` |

A missing file or key throws when the component renders. Fix the theme, not the
component.

### Linting

Run the linter after changing theme files:

```bash
php artisan design-system:lint
```

It reports missing files or variants against a reference design (`base-dual` by default)
and colour utilities without a `dark:` counterpart. Add `--design=app` to lint one
design, `--ignore=bg-white` for a deliberate exception, and `--strict` to fail on
warnings. Errors fail the command with exit code 1.

### Tailwind

Tailwind needs to see the theme classes. Either publish the themes or point `@source` at
the package views.

#### Publishing the themes

```bash
php artisan vendor:publish --tag=backend-design-system-themes
```

They land in `resources/views/backend-design-system`, inside Tailwind's normal scan, so
no `@source` line is needed with Tailwind v4. With Tailwind v3, add
`./resources/views/backend-design-system/**/*.blade.php` to the `content` array.

#### Using the default classes

If you keep the package themes in place, point Tailwind at the package views:

```css
/* resources/css/app.css */
@source '../../vendor/juaniquillo/backend-design-system/resources/views/**/*.blade.php';
```

With Tailwind v3, add the same path to the `content` array:

```js
content: [
    './vendor/juaniquillo/backend-design-system/resources/views/**/*.blade.php',
],
```

The bundled managers read from the package. Publishing is for Tailwind scanning; editing
the published copy alone does not change what the bundled designs render. Create an
application design with `path` or a custom manager when the classes need to change.

### Editing a bundled design

To edit a published copy, point an application design at it and make that design the
default. Publish a single design with
`php artisan vendor:publish --tag=backend-design-system-theme-base`:

```php
'designs' => [
    'base-editable' => [
        'label' => 'Base (editable)',
        'path' => 'views/backend-design-system/base',
        'dark' => 'none',
    ],
],
```

Then edit `resources/views/backend-design-system/base/*.blade.php`. Use `always` for
`base-dark` and `adaptive` for `base-dual`. For a production theme, prefer your own theme
folder and a custom `ThemeManager`.

## Accessibility

- `Field` wires `for`/`id`, `required`, `aria-invalid` and `aria-describedby` and gives
  the error element an id.
- `Checkbox` and `Radio` wrap the input in a label, so the text is part of the target.
- `ChoiceGroup` wraps grouped choices in a `<fieldset>` with a `<legend>` and wires its
  error to the fieldset.
- `Link::current()` adds `aria-current="page"`; `external()` adds a safe `rel`.
- `Accordion` uses native `<details>`/`<summary>`, so disclosure works without JavaScript.
- `Alert::live()` adds the correct live region role.
- `Stat` keeps `<dl>` semantics, reads the label before the value, and adds a hidden
  direction word to the delta.
- `required`, `disabled` and `aria-busy` become real HTML attributes.

Pass validation messages to `Field::error()`; the package does not read Laravel's error
bag automatically.

## Common mistakes

- Writing raw `<button>` or `<input>` markup instead of using a component.
- Using a variant string that is not one of the component constants.
- Adding Tailwind classes with `attributes()` instead of editing or creating a theme.
- Calling `component()` just to nest a component; slots accept design components
  directly.
- Forgetting to publish themes, so Tailwind never sees the classes.
- Editing published bundled themes and expecting the bundled manager to use them.
- Expecting CSRF or `_method` inputs by default; call `csrf()` and `methodInput()`.
- Using `live()` on alerts that are already present at page load.
- Using `loading()` without a stable label; keep the button text and let the busy state
  communicate progress.
- Using `current()` on a link that is not the current page.
- Passing a design to every component instead of relying on the bound design.
- Hand-writing icon + text HTML inside a link or button instead of a component label.
- Putting per-item `attributes()` on the `Tabs`/`Breadcrumb` container instead of the item.
- Passing a design component directly in a `CellBag`; call `->component()` first.
- Styling one card by editing the shared `card` theme instead of using
  `getBody()` or `getFooter()`.
- Skipping `design-system:lint` after changing an application theme.

## Verification

Render the component in Blade and assert the expected HTML:

```php
$this->blade('{{ $component }}', [
    'component' => Button::make()->label('Save'),
])
    ->assertSee('<button', false)
    ->assertSee('Save')
    ->assertSee('</button>', false);
```

Run the application's test suite after changing components, designs or themes.
