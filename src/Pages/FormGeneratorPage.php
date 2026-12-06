<?php

namespace Akshay\FilamentFormGeneratorPro\Pages;

use Akshay\FilamentFormGeneratorPro\FilamentFormGeneratorProPlugin;
use Akshay\FilamentFormGeneratorPro\Services\CodeGenerator;
use Filament\Pages\Page;
use Filament\Support\Enums\Width;
use Illuminate\Contracts\Support\Htmlable;
use Livewire\Attributes\Renderless;

class FormGeneratorPage extends Page
{
    protected string $view = 'filament-form-generator-pro::pages.form-generator';

    protected static ?string $slug = 'filament-form-generator-pro';

    public function getMaxContentWidth(): Width | string | null
    {
        return Width::Full;
    }

    public static function canAccess(): bool
    {
        try {
            return FilamentFormGeneratorProPlugin::get()->isAuthorized();
        } catch (\Throwable $e) {
            return app()->environment(['local', 'testing']);
        }
    }

    public static function getNavigationGroup(): string | \UnitEnum | null
    {
        try {
            return FilamentFormGeneratorProPlugin::get()->getNavigationGroup();
        } catch (\Throwable $e) {
            return config('filament-form-generator-pro.navigation.group', 'Development');
        }
    }

    public static function getNavigationIcon(): string | \BackedEnum | Htmlable | null
    {
        try {
            return FilamentFormGeneratorProPlugin::get()->getNavigationIcon();
        } catch (\Throwable $e) {
            return config('filament-form-generator-pro.navigation.icon', 'heroicon-o-sparkles');
        }
    }

    public static function getNavigationLabel(): string | Htmlable
    {
        try {
            return FilamentFormGeneratorProPlugin::get()->getNavigationLabel();
        } catch (\Throwable $e) {
            return config('filament-form-generator-pro.navigation.label', 'Form Generator Pro');
        }
    }

    public static function getNavigationSort(): ?int
    {
        try {
            return FilamentFormGeneratorProPlugin::get()->getNavigationSort();
        } catch (\Throwable $e) {
            return config('filament-form-generator-pro.navigation.sort', 98);
        }
    }

    public function getTitle(): string | Htmlable
    {
        return static::getNavigationLabel();
    }

    /**
     * Renderless so Livewire does not morph the Alpine canvas on each edit.
     */
    #[Renderless]
    public function generateCode(array $nodes, bool $wrapInMethod = false, bool $useFqcn = false): string
    {
        $generator = new CodeGenerator(
            importStyle: $useFqcn ? 'fqcn' : 'imported',
            indentSpaces: (int) config('filament-form-generator-pro.code_generation.indent_spaces', 4),
        );

        return $generator->generate($nodes, $wrapInMethod);
    }
}
