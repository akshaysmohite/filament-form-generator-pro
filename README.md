# Filament Form Generator Pro

Free visual builder for **Filament 5**. Arrange the form and layout components Filament ships, then copy a PHP schema into a Resource, Page, or schema class.

It generates code you paste into your app. It does not render a finished public form, store submissions, or give visitors a form URL. The Filament 3 package `akshaysmohite/filament-form-generator` is a separate plugin with a different page slug.

## Screenshots

The workspace is the component list, the form preview, and the field settings for the selected component.

![Form Generator Pro builder](https://raw.githubusercontent.com/akshaysmohite/filament-form-generator-pro/main/docs/images/builder.jpg)

The same form exported as Filament 5 PHP.

![Generated PHP schema](https://raw.githubusercontent.com/akshaysmohite/filament-form-generator-pro/main/docs/images/generated-code.jpg)

Dark mode uses the same layout.

![Form Generator Pro in dark mode](https://raw.githubusercontent.com/akshaysmohite/filament-form-generator-pro/main/docs/images/builder-dark.jpg)

## Requirements

| Package | Version |
| --- | --- |
| PHP | 8.2 or newer |
| Laravel | 11.28, 12, or 13 |
| Filament | 5.x |

## Components

Layout, from `Filament\Schemas\Components`:

- Section, Grid, Flex, Fieldset, Group
- Tabs and Tab
- Wizard and Step
- Callout

Fields, from `Filament\Forms\Components`:

- Text input (text, email, numeric, integer, password, tel, url), textarea, rich editor, markdown editor, code editor, hidden
- Select, radio, checkbox, checkbox list, toggle, toggle buttons
- Date picker, date-time picker, time picker
- File upload, color picker, slider
- Repeater, builder blocks, tags input, key-value

Also:

- Relationship selects (`BelongsTo` / `BelongsToMany` when multiple)
- Layout `relationship()` for `HasOne`, `BelongsTo`, and `MorphOne`
- `visible()` closures, `visibleOn()` / `hiddenOn()`, and `live()`
- Column span, JSON import and export, full-screen workspace

Custom fields and infolist entries are not in this builder.

## Installation

```bash
composer require akshaysmohite/filament-form-generator-pro
php artisan filament:assets
```

Register it on the panel:

```php
use Akshay\FilamentFormGeneratorPro\FilamentFormGeneratorProPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->plugins([
            FilamentFormGeneratorProPlugin::make()
                ->navigationGroup('Development'),
        ]);
}
```

Open **Form Generator Pro**. On a default panel the page is `/admin/filament-form-generator-pro`.

The free Filament 3 package can stay installed beside this one. They use different plugin ids and page slugs.

## Configuration

```bash
php artisan vendor:publish --tag="filament-form-generator-pro-config"
```

The page is limited to `local` and `testing`. Use `['*']` or authorize it yourself:

```php
FilamentFormGeneratorProPlugin::make()
    ->authorize(fn () => auth()->user()?->isSuperAdmin());
```

## Generated code

A wrapped export looks like a Filament 5 resource form:

```php
use Filament\Schemas\Schema;

public static function form(Schema $schema): Schema
{
    return $schema
        ->components([
            // ...
        ]);
}
```

Layout components import from `Filament\Schemas\Components`. Fields import from `Filament\Forms\Components`. Turn on fully qualified class names when you want `\Filament\...` instead of `use` statements.

Conditional visibility compares the other field with a strict string check, or with `filled()`, `blank()`, or a boolean cast. Mark the watched field **Live** so Filament refreshes the schema when it changes.

## Local development

Point a Filament 5 app at this checkout:

```json
"repositories": [
    {
        "type": "path",
        "url": "../filament-form-generator-pro",
        "options": {
            "symlink": true
        }
    }
],
"require": {
    "akshaysmohite/filament-form-generator-pro": "@dev"
}
```

```bash
composer update akshaysmohite/filament-form-generator-pro
php artisan filament:assets
```

## Tests

```bash
php tests/CodeGeneratorTest.php
```

## License

MIT. See [LICENSE.md](LICENSE.md). The plugin is free to use. Sponsorships are optional and are not a support contract. You can sponsor the work on [GitHub Sponsors](https://github.com/sponsors/akshaysmohite).
