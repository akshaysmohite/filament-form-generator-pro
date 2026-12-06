<section
    @dragover.prevent="dragOverCanvas = true"
    @dragleave.prevent="dragOverCanvas = false"
    @drop.prevent="onDropOnCanvas()"
    :class="dragOverCanvas ? 'bg-amber-50/50 dark:bg-amber-950/20' : 'bg-white dark:bg-gray-900'"
    class="fg-canvas transition"
>
    <div class="mb-4">
        <h3 class="text-base font-semibold text-gray-950 dark:text-gray-100">Form preview</h3>
        <p class="mt-1 text-sm text-gray-500">Drop a component on a row to place it before that row. Drop it on the dashed area to nest it inside a container.</p>
    </div>

    <div x-show="nodes.length === 0" class="fg-drop flex flex-col items-center justify-center rounded-xl border border-gray-300 px-6 py-10 text-center">
        <p class="text-sm font-medium text-gray-950 dark:text-gray-200">This form is empty</p>
        <p class="mt-1 max-w-sm text-sm text-gray-500">Add a section, grid, wizard, or field from the palette.</p>
    </div>

    <div class="flex flex-col gap-2">
        <template x-for="row in flatNodes" :key="row.node.id">
            <div :style="`padding-left: ${row.depth * 1.15}rem`">
                <div
                    draggable="true"
                    @dragstart.stop="onNodeReorderStart($event, row.node.id)"
                    @dragover.prevent
                    @drop.stop.prevent="onDropBefore(row.node.id)"
                    @click="selectNode(row.node.id)"
                    :class="selectedNodeId === row.node.id ? 'fg-on' : 'border-gray-200 dark:border-gray-700'"
                    class="flex items-center gap-2 rounded-xl border bg-white px-3 py-2 dark:bg-gray-900"
                >
                    <span class="fg-grip shrink-0">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><circle cx="7" cy="6" r="1.1"></circle><circle cx="13" cy="6" r="1.1"></circle><circle cx="7" cy="10" r="1.1"></circle><circle cx="13" cy="10" r="1.1"></circle><circle cx="7" cy="14" r="1.1"></circle><circle cx="13" cy="14" r="1.1"></circle></svg>
                    </span>
                    <span class="rounded bg-gray-100 px-1.5 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-gray-500 dark:bg-gray-800" x-text="row.node.type"></span>
                    <span class="min-w-0 flex-1 truncate text-sm text-gray-950 dark:text-gray-100" x-text="nodeTitle(row.node)"></span>
                    <button type="button" @click.stop="duplicateNode(row.node.id)" class="rounded p-1 text-gray-400 hover:text-gray-700" title="Duplicate">
                        <x-filament::icon icon="heroicon-o-document-duplicate" class="h-4 w-4" />
                    </button>
                    <button type="button" @click.stop="deleteNode(row.node.id)" class="rounded p-1 text-red-500" title="Delete">
                        <x-filament::icon icon="heroicon-o-trash" class="h-4 w-4" />
                    </button>
                </div>
                <div
                    x-show="isContainer(row.node.type)"
                    @dragover.prevent
                    @drop.stop.prevent="onDropInside(row.node.id)"
                    class="fg-drop mt-1 rounded-lg border border-gray-300 px-3 py-2 text-[11px] text-gray-400"
                    x-text="childKind(row.node.type) ? ('Drop a ' + childKind(row.node.type) + ' here, or add one from the inspector') : 'Drop fields inside'"
                ></div>
            </div>
        </template>
    </div>
</section>
