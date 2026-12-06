<x-filament-panels::page>
    <div wire:ignore>
    <div
        x-load
        x-load-src="{{ \Filament\Support\Facades\FilamentAsset::getAlpineComponentSrc('filament-form-generator-pro', 'akshaysmohite/filament-form-generator-pro') }}"
        x-data="formGenerator()"
        x-ref="workspace"
        x-bind:class="{ 'fg-immersive': immersive }"
        @keydown.escape.window="if (immersive) { immersive = false }"
        class="fg-workspace"
    >
        <style>
            .fg-workspace, .fg-workspace * { box-sizing: border-box; }
            .fg-workspace {
                display: flex;
                flex-direction: column;
                gap: 1rem;
                width: 100%;
                color: #030712;
                font-family: inherit;
            }
            .fg-workspace svg { width: 1rem; height: 1rem; flex: none; }
            .fg-workspace button { font-family: inherit; cursor: pointer; }

            .fg-toolbar {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 0.75rem;
                padding: 0.75rem;
                border: 1px solid #e5e7eb;
                border-radius: 0.75rem;
                background: #fff;
                box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
            }
            .fg-tabs {
                display: inline-flex;
                align-items: center;
                gap: 0.25rem;
                padding: 0.25rem;
                border-radius: 0.5rem;
                background: #f3f4f6;
            }
            .fg-tab {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                border: 0;
                background: transparent;
                color: #6b7280;
                border-radius: 0.375rem;
                padding: 0.375rem 0.75rem;
                font-size: 0.875rem;
                font-weight: 500;
            }
            .fg-tab:hover { color: #1f2937; }
            .fg-tab-on { background: #fff; color: #111827; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06); }
            .fg-count {
                border-radius: 999px;
                background: #e5e7eb;
                color: #374151;
                padding: 0.05rem 0.4rem;
                font-size: 0.75rem;
                font-weight: 600;
            }
            .fg-actions { display: flex; align-items: center; gap: 0.5rem; }
            .fg-btn, .fg-btn-primary {
                display: inline-flex;
                align-items: center;
                gap: 0.35rem;
                border-radius: 0.5rem;
                padding: 0.375rem 0.75rem;
                font-size: 0.75rem;
                font-weight: 600;
            }
            .fg-btn {
                border: 1px solid #d1d5db;
                background: #fff;
                color: #374151;
            }
            .fg-btn:hover { background: #f9fafb; }
            .fg-btn-primary {
                border: 0;
                background: #d97706;
                color: #fff;
                box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06);
            }
            .fg-btn-primary:hover { background: #f59e0b; }
            .fg-icon-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border: 0;
                background: transparent;
                color: #9ca3af;
                border-radius: 0.5rem;
                padding: 0.375rem;
            }
            .fg-icon-btn:hover { color: #ef4444; background: #fef2f2; }

            .fg-shell {
                overflow: hidden;
                border: 1px solid #e5e7eb;
                border-radius: 0.75rem;
                background: #fff;
                box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
            }
            .fg-builder { display: grid; grid-template-columns: 1fr; }
            .fg-side, .fg-inspector {
                background: #f9fafb;
                padding: 1rem;
            }
            .fg-side { border-bottom: 1px solid #e5e7eb; }
            .fg-inspector { border-top: 1px solid #e5e7eb; }
            .fg-side h3, .fg-inspector h3 { margin: 0; font-size: 0.875rem; font-weight: 600; color: #030712; }
            .fg-side > p { margin: 0.25rem 0 1rem; font-size: 0.75rem; line-height: 1.25rem; color: #6b7280; }
            .fg-group { margin-bottom: 1rem; }
            .fg-group h4 {
                margin: 0 0 0.5rem;
                font-size: 0.68rem;
                font-weight: 600;
                letter-spacing: 0.04em;
                text-transform: uppercase;
                color: #9ca3af;
            }
            .fg-tiles { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; }
            .fg-tile {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 0.5rem;
                padding: 1rem 0.5rem;
                border: 1px solid #e5e7eb;
                border-radius: 0.75rem;
                background: #fff;
                text-align: center;
                cursor: grab;
                user-select: none;
            }
            .fg-tile svg { width: 1.25rem; height: 1.25rem; color: #6b7280; }
            .fg-tile span:last-child { font-size: 0.75rem; font-weight: 500; color: #030712; }
            .fg-tile:hover { border-color: #f59e0b; }

            .fg-canvas { min-height: 36rem; padding: 1.25rem 1.5rem; background: #fff; }
            .fg-canvas-hot { background: #fffbeb; }
            .fg-canvas-head h3 { margin: 0; font-size: 1rem; font-weight: 600; }
            .fg-canvas-head p { margin: 0.25rem 0 1rem; font-size: 0.875rem; color: #6b7280; }
            .fg-empty {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                border: 1px dashed #d1d5db;
                border-radius: 0.75rem;
                padding: 2rem 1.5rem;
                text-align: center;
            }
            .fg-empty-icon {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 2.5rem;
                height: 2.5rem;
                margin-bottom: 0.75rem;
                border-radius: 999px;
                background: #f3f4f6;
                color: #9ca3af;
            }
            .fg-empty-icon svg { width: 1.5rem; height: 1.5rem; }
            .fg-empty-title { margin: 0; font-size: 0.875rem; font-weight: 500; color: #030712; }
            .fg-empty-copy { margin: 0.25rem 0 0; max-width: 20rem; font-size: 0.875rem; color: #6b7280; }
            .fg-nodes { display: flex; flex-direction: column; gap: 0.75rem; }
            .fg-node {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                border: 1px solid #e5e7eb;
                border-radius: 0.75rem;
                background: #fff;
                padding: 0.75rem;
            }
            .fg-grip { display: inline-flex; color: #d1d5db; cursor: grab; }
            .fg-grip svg { width: 1.25rem; height: 1.25rem; }
            .fg-type {
                border-radius: 0.25rem;
                background: #f3f4f6;
                color: #6b7280;
                padding: 0.1rem 0.35rem;
                font-size: 0.62rem;
                font-weight: 600;
                letter-spacing: 0.04em;
                text-transform: uppercase;
            }
            .fg-title { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 0.875rem; }
            .fg-on { border-color: #f59e0b !important; box-shadow: 0 0 0 1px #f59e0b; }
            .fg-nest {
                margin-top: 0.35rem;
                border: 1px dashed #d1d5db;
                border-radius: 0.75rem;
                padding: 0.5rem 0.75rem;
                text-align: center;
                font-size: 0.75rem;
                color: #9ca3af;
            }
            .fg-field-actions { display: flex; align-items: center; gap: 0.15rem; }
            .fg-field-actions button {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border: 0;
                background: transparent;
                color: #6b7280;
                border-radius: 0.375rem;
                padding: 0.25rem;
            }
            .fg-field-actions button:hover { background: #f3f4f6; color: #374151; }
            .fg-delete-btn { color: #ef4444 !important; }
            .fg-delete-btn:hover { background: #fef2f2 !important; color: #dc2626 !important; }

            .fg-inspector-head {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.5rem;
                margin-bottom: 0.75rem;
                padding-bottom: 0.5rem;
                border-bottom: 1px solid #f3f4f6;
            }
            .fg-type-badge {
                border-radius: 0.25rem;
                background: #fffbeb;
                color: #d97706;
                padding: 0.1rem 0.45rem;
                font-size: 0.75rem;
                font-weight: 600;
            }
            .fg-inspector-empty {
                padding: 3rem 0.5rem;
                text-align: center;
                color: #9ca3af;
                font-size: 0.75rem;
            }
            .fg-inspector-empty svg { width: 2rem; height: 2rem; margin: 0 auto 0.5rem; color: #d1d5db; }
            .fg-inspector-empty p { margin: 0; }
            .fg-inspector .flex { display: flex; }
            .fg-inspector .flex-col { flex-direction: column; }
            .fg-inspector .items-center { align-items: center; }
            .fg-inspector .justify-between { justify-content: space-between; }
            .fg-inspector .gap-1 { gap: 0.25rem; }
            .fg-inspector .gap-2 { gap: 0.5rem; }
            .fg-inspector .gap-3 { gap: 0.75rem; }
            .fg-inspector .grid { display: grid; }
            .fg-inspector .grid-cols-2 { grid-template-columns: 1fr 1fr; }
            .fg-inspector .grid-cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .fg-inspector .border-t { border-top: 1px solid #f3f4f6; }
            .fg-inspector .pt-3 { padding-top: 0.75rem; }
            .fg-inspector .mb-1 { margin-bottom: 0.25rem; }
            .fg-inspector .mb-2 { margin-bottom: 0.5rem; }
            .fg-inspector .mb-0 { margin-bottom: 0; }
            .fg-inspector .text-amber-700 { color: #b45309; font-size: 0.7rem; font-weight: 600; background: transparent; border: 0; }
            .fg-inspector button.rounded-lg {
                border: 1px solid #fcd34d;
                background: #fffbeb;
                color: #92400e;
                border-radius: 0.5rem;
                padding: 0.5rem 0.75rem;
                font-size: 0.75rem;
                font-weight: 600;
            }

            .fg-panels { display: flex; flex-direction: column; gap: 1rem; }
            .fg-code-bar, .fg-json-bar {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 0.75rem;
                padding: 0.75rem;
                border: 1px solid #e5e7eb;
                border-radius: 0.75rem;
                background: #fff;
                font-size: 0.75rem;
                color: #6b7280;
            }
            .fg-code-options { display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; }
            .fg-code-panel, .fg-json-panel {
                min-height: 12rem;
                padding: 1rem;
                border-radius: 0.75rem;
                border: 1px solid #374151;
                background: #111827;
                overflow-x: auto;
            }
            .fg-code-panel pre, .fg-json-panel textarea {
                margin: 0;
                width: 100%;
                border: 0;
                background: transparent;
                color: #a7f3d0;
                font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
                font-size: 0.75rem;
                line-height: 1.6;
                white-space: pre-wrap;
                word-break: break-word;
            }
            .fg-json-panel textarea { min-height: 16rem; resize: vertical; }
            .fg-json-panel textarea:focus { outline: none; }
            .fg-hint { margin: 0; color: #9ca3af; font-size: 0.75rem; }
            .fg-field {
                width: 100%;
                border-radius: 0.5rem;
                border: 1px solid #e5e7eb;
                background: #fff;
                padding: 0.5rem 0.75rem;
                font-size: 0.875rem;
                color: #111827;
            }
            .fg-field:focus { outline: none; border-color: #f59e0b; box-shadow: 0 0 0 1px #f59e0b; }
            .fg-label { display: block; margin-bottom: 0.25rem; font-size: 0.75rem; font-weight: 600; color: #374151; }
            .fg-check { display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: #374151; }
            .fg-check input { margin: 0; }

            .fg-workspace:fullscreen,
            .fg-workspace:-webkit-full-screen,
            .fg-immersive {
                width: 100%;
                height: 100%;
                padding: 1rem 1.25rem 1.25rem;
                overflow: auto;
                background: #f3f4f6;
            }
            .fg-immersive { position: fixed; inset: 0; z-index: 120; }
            .fg-workspace:fullscreen .fg-builder,
            .fg-workspace:-webkit-full-screen .fg-builder,
            .fg-immersive .fg-builder { min-height: calc(100vh - 7.5rem); }
            .fg-workspace:fullscreen .fg-canvas,
            .fg-workspace:-webkit-full-screen .fg-canvas,
            .fg-immersive .fg-canvas { min-height: calc(100vh - 10rem); }

            .dark .fg-workspace { color: #f9fafb; }
            .dark .fg-toolbar, .dark .fg-shell, .dark .fg-canvas, .dark .fg-code-bar, .dark .fg-json-bar, .dark .fg-tile, .dark .fg-node, .dark .fg-btn { background: #111827; border-color: #1f2937; color: #f9fafb; }
            .dark .fg-tabs { background: #1f2937; }
            .dark .fg-tab-on { background: #030712; color: #fff; }
            .dark .fg-count { background: #1f2937; color: #d1d5db; }
            .dark .fg-side, .dark .fg-inspector { background: #030712; border-color: #1f2937; }
            .dark .fg-side h3, .dark .fg-inspector h3, .dark .fg-tile span:last-child, .dark .fg-empty-title, .dark .fg-canvas-head h3 { color: #f9fafb; }
            .dark .fg-field { border-color: #374151; background: #111827; color: #f9fafb; }
            .dark .fg-label, .dark .fg-check { color: #d1d5db; }
            .dark .fg-workspace:fullscreen,
            .dark .fg-workspace:-webkit-full-screen,
            .dark .fg-immersive { background: #030712; }

            @media (min-width: 1180px) {
                .fg-builder { grid-template-columns: 248px minmax(0, 1fr) 292px; }
                .fg-side { border-right: 1px solid #e5e7eb; border-bottom: 0; }
                .fg-inspector { border-left: 1px solid #e5e7eb; border-top: 0; }
                .fg-workspace:fullscreen .fg-builder,
                .fg-workspace:-webkit-full-screen .fg-builder,
                .fg-immersive .fg-builder { grid-template-columns: 272px minmax(0, 1fr) 320px; }
            }
        </style>

        <div class="fg-toolbar">
            <div class="fg-tabs">
                <button type="button" @click="activeTab = 'canvas'" :class="activeTab === 'canvas' && 'fg-tab-on'" class="fg-tab">
                    <x-filament::icon icon="heroicon-o-squares-plus" class="h-4 w-4" />
                    <span>Visual Canvas</span>
                    <span class="fg-count" x-text="totalComponentsCount()"></span>
                </button>
                <button type="button" @click="showCodeTab()" :class="activeTab === 'code' && 'fg-tab-on'" class="fg-tab">
                    <x-filament::icon icon="heroicon-o-code-bracket" class="h-4 w-4" />
                    <span>Generated PHP Code</span>
                </button>
                <button type="button" @click="showJsonTab()" :class="activeTab === 'json' && 'fg-tab-on'" class="fg-tab">
                    <x-filament::icon icon="heroicon-o-document-text" class="h-4 w-4" />
                    <span>JSON Schema</span>
                </button>
            </div>
            <div class="fg-actions">
                <button type="button" @click="toggleFullscreen()" class="fg-btn" :title="isFullscreen ? 'Exit full screen (Esc)' : 'Enter full screen'">
                    <span x-text="isFullscreen ? 'Exit full screen' : 'Full screen'"></span>
                </button>
                <button type="button" @click="copyPhpCode()" class="fg-btn-primary">
                    <x-filament::icon icon="heroicon-o-clipboard-document" class="h-4 w-4" />
                    <span x-text="copied ? 'Copied to Clipboard!' : 'Copy PHP Code'"></span>
                </button>
                <button type="button" @click="clearAll()" class="fg-icon-btn" title="Clear All Fields">
                    <x-filament::icon icon="heroicon-o-trash" class="h-4 w-4" />
                </button>
            </div>
        </div>

        <div x-show="activeTab === 'canvas'" class="fg-shell">
            <div class="fg-builder">
                @include('filament-form-generator-pro::pages.partials.palette')
                @include('filament-form-generator-pro::pages.partials.canvas')
                @include('filament-form-generator-pro::pages.partials.inspector')
            </div>
        </div>

        <div x-show="activeTab === 'code'" class="fg-panels">
            <div class="fg-code-bar">
                <div class="fg-code-options">
                    <label class="fg-check">
                        <input type="checkbox" x-model="codeSettings.wrapInMethod" />
                        <span>Wrap in `public static function form(Schema $schema)`</span>
                    </label>
                    <label class="fg-check">
                        <input type="checkbox" x-model="codeSettings.useFqcn" />
                        <span>Use FQCN (`Forms\Components\...`)</span>
                    </label>
                </div>
                <button type="button" @click="copyPhpCode()" class="fg-btn-primary">
                    <x-filament::icon icon="heroicon-o-clipboard-document" class="h-4 w-4" />
                    <span x-text="copied ? 'Copied!' : 'Copy Code'"></span>
                </button>
            </div>
            <div class="fg-code-panel">
                <p x-show="codeLoading" class="fg-hint">Generating PHP code…</p>
                <p x-show="!codeLoading && !generatedCode" class="fg-hint">Add fields on the Visual Canvas tab, then open this tab again.</p>
                <pre x-show="!codeLoading && generatedCode"><code x-text="generatedCode"></code></pre>
            </div>
        </div>

        <div x-show="activeTab === 'json'" class="fg-panels">
            <div class="fg-json-bar">
                <span>You can copy this JSON to save your design, or paste previously exported JSON and click “Load Schema”.</span>
                <button type="button" @click="loadJsonFromInput()" class="fg-btn">Load JSON into Canvas</button>
            </div>
            <div class="fg-json-panel">
                <textarea x-model="jsonDraft" rows="16"></textarea>
            </div>
        </div>
    </div>
    </div>
</x-filament-panels::page>
