<section
    @dragover.prevent="dragOverCanvas = true"
    @dragleave.prevent="dragOverCanvas = false"
    @drop.prevent="onDropOnCanvas()"
    class="fg-canvas"
    :class="dragOverCanvas && 'fg-canvas-hot'"
>
    <div class="fg-canvas-head">
        <h3>Form preview</h3>
        <p>Drag components from the toolbox. Click a field to edit it on the right.</p>
    </div>

    <div x-show="nodes.length === 0" class="fg-empty">
        <div class="fg-empty-icon">
            <x-filament::icon icon="heroicon-o-cursor-arrow-rays" class="h-6 w-6" />
        </div>
        <p class="fg-empty-title">This form is empty</p>
        <p class="fg-empty-copy">Add a component from the toolbox on the left.</p>
    </div>

    <div class="fg-nodes">
        <template x-for="row in flatNodes" :key="row.node.id">
            <div :style="`padding-left: ${row.depth * 1.15}rem`">
                <div
                    draggable="true"
                    @dragstart.stop="onNodeReorderStart($event, row.node.id)"
                    @dragover.prevent
                    @drop.stop.prevent="onDropBefore(row.node.id)"
                    @click="selectNode(row.node.id)"
                    class="fg-node"
                    :class="selectedNodeId === row.node.id && 'fg-on'"
                >
                    <span class="fg-grip" title="Drag to reorder">
                        <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><circle cx="7" cy="4.5" r="1.15"></circle><circle cx="13" cy="4.5" r="1.15"></circle><circle cx="7" cy="10" r="1.15"></circle><circle cx="13" cy="10" r="1.15"></circle><circle cx="7" cy="15.5" r="1.15"></circle><circle cx="13" cy="15.5" r="1.15"></circle></svg>
                    </span>
                    <span class="fg-type" x-text="row.node.type"></span>
                    <span class="fg-title" x-text="nodeTitle(row.node)"></span>
                    <div class="fg-field-actions">
                        <button type="button" @click.stop="duplicateNode(row.node.id)" title="Duplicate">
                            <x-filament::icon icon="heroicon-o-document-duplicate" class="h-4 w-4" />
                        </button>
                        <button type="button" @click.stop="deleteNode(row.node.id)" class="fg-delete-btn" title="Delete">
                            <x-filament::icon icon="heroicon-o-trash" class="h-4 w-4" />
                        </button>
                    </div>
                </div>
                <div
                    x-show="isContainer(row.node.type)"
                    @dragover.prevent
                    @drop.stop.prevent="onDropInside(row.node.id)"
                    class="fg-nest"
                    x-text="childKind(row.node.type) ? ('Drop a ' + childKind(row.node.type) + ' here, or add one from the inspector') : 'Drop fields here'"
                ></div>
            </div>
        </template>
    </div>
</section>
