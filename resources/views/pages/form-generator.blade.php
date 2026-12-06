<x-filament-panels::page>
    <div wire:ignore>
    <div
        x-load
        x-load-src="{{ \Filament\Support\Facades\FilamentAsset::getAlpineComponentSrc('filament-form-generator-pro', 'akshaysmohite/filament-form-generator-pro') }}"
        x-data="formGenerator()"
        x-ref="workspace"
        x-bind:class="{ 'fg-immersive': immersive }"
        @keydown.escape.window="if (immersive) { immersive = false }"
        class="fg-workspace flex flex-col gap-4 font-sans text-gray-950 dark:text-gray-100"
    >
        <style>
            .fg-builder { display: grid; grid-template-columns: 1fr; }
            @media (min-width: 1180px) {
                .fg-builder { grid-template-columns: 260px minmax(0, 1fr) 320px; }
                .fg-side { border-right: 1px solid #e5e7eb; border-bottom: 0; }
                .fg-inspector { border-left: 1px solid #e5e7eb; border-top: 0; }
            }
            .fg-workspace:fullscreen,
            .fg-workspace:-webkit-full-screen,
            .fg-immersive {
                box-sizing: border-box;
                width: 100%;
                height: 100%;
                padding: 1rem 1.25rem 1.25rem;
                overflow: auto;
                background-color: #f3f4f6;
            }
            .fg-immersive { position: fixed; inset: 0; z-index: 120; }
            .dark .fg-workspace:fullscreen,
            .dark .fg-workspace:-webkit-full-screen,
            .dark .fg-immersive { background-color: #030712; }
            .fg-canvas { min-height: 36rem; padding: 1.25rem 1.5rem; }
            .fg-tiles { display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; }
            .fg-tile { cursor: grab; }
            .fg-tile:hover { border-color: #d97706; }
            .fg-grip { cursor: grab; color: #d1d5db; }
            .fg-on { border-color: #d97706 !important; box-shadow: 0 0 0 1px #d97706; }
            .fg-drop { border-style: dashed; }
            .fg-code-panel, .fg-json-panel {
                min-height: 12rem;
                padding: 1rem;
                border-radius: 0.75rem;
                border: 1px solid #374151;
                background-color: #111827;
                overflow-x: auto;
            }
            .fg-code-panel pre, .fg-json-panel textarea {
                margin: 0;
                width: 100%;
                font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
                font-size: 0.75rem;
                line-height: 1.6;
                color: #a7f3d0;
                white-space: pre-wrap;
                word-break: break-word;
            }
            .fg-json-panel textarea { min-height: 16rem; border: 0; background: transparent; resize: vertical; }
            .fg-json-panel textarea:focus { outline: none; }
            .fg-field { width: 100%; border-radius: 0.5rem; border: 1px solid #e5e7eb; background: #fff; padding: 0.45rem 0.7rem; font-size: 0.875rem; }
            .dark .fg-field { border-color: #374151; background: #111827; color: #f9fafb; }
            .fg-label { display: block; margin-bottom: 0.25rem; font-size: 0.75rem; font-weight: 600; color: #374151; }
            .dark .fg-label { color: #d1d5db; }
            .fg-check { display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: #374151; }
            .dark .fg-check { color: #d1d5db; }
        </style>

        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-gray-200 bg-white p-3 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="inline-flex items-center gap-1 rounded-lg bg-gray-100 p-1 dark:bg-gray-800">
                <button type="button" @click="activeTab = 'canvas'" :class="activeTab === 'canvas' ? 'bg-white text-gray-900 shadow-sm dark:bg-gray-900 dark:text-white' : 'text-gray-500'" class="flex items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium">
                    <x-filament::icon icon="heroicon-o-squares-plus" class="h-4 w-4" />
                    <span>Canvas</span>
                    <span class="rounded-full bg-amber-100 px-1.5 py-0.5 text-xs font-semibold text-amber-800" x-text="totalComponentsCount()"></span>
                </button>
                <button type="button" @click="showCodeTab()" :class="activeTab === 'code' ? 'bg-white text-gray-900 shadow-sm dark:bg-gray-900 dark:text-white' : 'text-gray-500'" class="flex items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium">
                    <x-filament::icon icon="heroicon-o-code-bracket" class="h-4 w-4" />
                    <span>PHP</span>
                </button>
                <button type="button" @click="showJsonTab()" :class="activeTab === 'json' ? 'bg-white text-gray-900 shadow-sm dark:bg-gray-900 dark:text-white' : 'text-gray-500'" class="flex items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium">
                    <x-filament::icon icon="heroicon-o-document-text" class="h-4 w-4" />
                    <span>JSON</span>
                </button>
            </div>
            <div class="flex items-center gap-2">
                <span class="rounded-full bg-amber-50 px-2 py-1 text-[11px] font-semibold uppercase tracking-wide text-amber-700">Filament 5</span>
                <button type="button" @click="toggleFullscreen()" class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200">
                    <span x-text="isFullscreen ? 'Exit full screen' : 'Full screen'"></span>
                </button>
                <button type="button" @click="copyPhpCode()" class="rounded-lg bg-amber-600 px-3 py-1.5 text-xs font-semibold text-white">
                    <span x-text="copied ? 'Copied' : 'Copy PHP'"></span>
                </button>
                <button type="button" @click="clearAll()" class="rounded-lg p-1.5 text-gray-400 hover:text-red-500" title="Clear canvas">
                    <x-filament::icon icon="heroicon-o-trash" class="h-4 w-4" />
                </button>
            </div>
        </div>

        <div x-show="activeTab === 'canvas'" class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="fg-builder">
                @include('filament-form-generator-pro::pages.partials.palette')
                @include('filament-form-generator-pro::pages.partials.canvas')
                @include('filament-form-generator-pro::pages.partials.inspector')
            </div>
        </div>

        <div x-show="activeTab === 'code'" class="flex flex-col gap-4">
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-gray-200 bg-white p-3 text-xs dark:border-gray-800 dark:bg-gray-900">
                <div class="flex flex-wrap items-center gap-4">
                    <label class="fg-check">
                        <input type="checkbox" x-model="codeSettings.wrapInMethod" class="rounded text-amber-600" />
                        <span>Wrap in form(Schema $schema)</span>
                    </label>
                    <label class="fg-check">
                        <input type="checkbox" x-model="codeSettings.useFqcn" class="rounded text-amber-600" />
                        <span>Fully qualified class names</span>
                    </label>
                </div>
                <button type="button" @click="copyPhpCode()" class="rounded-lg bg-amber-600 px-3 py-1.5 text-xs font-semibold text-white" x-text="copied ? 'Copied' : 'Copy code'"></button>
            </div>
            <div class="fg-code-panel">
                <p x-show="codeLoading" class="text-xs text-gray-400">Generating PHP…</p>
                <pre x-show="!codeLoading && generatedCode"><code x-text="generatedCode"></code></pre>
            </div>
        </div>

        <div x-show="activeTab === 'json'" class="flex flex-col gap-4">
            <div class="flex items-center justify-between rounded-xl border border-gray-200 bg-white p-3 text-xs text-gray-500 dark:border-gray-800 dark:bg-gray-900">
                <span>Export this JSON with the form, or paste a saved schema and load it.</span>
                <button type="button" @click="loadJsonFromInput()" class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-700 dark:border-gray-700 dark:text-gray-200">Load JSON</button>
            </div>
            <div class="fg-json-panel">
                <textarea x-model="jsonDraft" rows="16"></textarea>
            </div>
        </div>
    </div>
    </div>
</x-filament-panels::page>
