<aside class="fg-side max-h-[48rem] overflow-y-auto border-b border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-950">
    <h3 class="text-sm font-semibold text-gray-950 dark:text-gray-100">Components</h3>
    <p class="mb-4 mt-1 text-xs leading-5 text-gray-500">Click or drag a component onto the canvas. Tabs, wizards, and builders start with one child.</p>

    <template x-for="group in paletteGroups" :key="group.label">
        <div class="mb-4">
            <h4 class="mb-2 text-[11px] font-semibold uppercase tracking-wide text-gray-400" x-text="group.label"></h4>
            <div class="fg-tiles">
                <template x-for="item in group.items" :key="group.label + item.label">
                    <div
                        draggable="true"
                        @dragstart="onDragStart($event, item)"
                        @click="addComponent(item.type, item)"
                        class="fg-tile flex select-none flex-col items-center justify-center gap-1 rounded-xl border border-gray-200 bg-white px-2 py-3 text-center dark:border-gray-700 dark:bg-gray-900"
                    >
                        <span class="text-gray-500" x-html="item.iconSvg"></span>
                        <span class="text-[11px] font-medium text-gray-950 dark:text-gray-200" x-text="item.label"></span>
                    </div>
                </template>
            </div>
        </div>
    </template>
</aside>
