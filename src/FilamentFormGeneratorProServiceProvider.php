<?php

namespace Akshay\FilamentFormGeneratorPro;

use Filament\Support\Assets\AlpineComponent;
use Filament\Support\Facades\FilamentAsset;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentFormGeneratorProServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-form-generator-pro';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasConfigFile()
            ->hasViews();
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(Services\CodeGenerator::class, function () {
            return new Services\CodeGenerator(
                importStyle: config('filament-form-generator-pro.code_generation.import_style', 'imported'),
                indentSpaces: (int) config('filament-form-generator-pro.code_generation.indent_spaces', 4),
            );
        });
    }

    public function packageBooted(): void
    {
        FilamentAsset::register([
            AlpineComponent::make('filament-form-generator-pro', __DIR__ . '/../resources/js/form-generator.js'),
        ], package: 'akshaysmohite/filament-form-generator-pro');
    }
}
