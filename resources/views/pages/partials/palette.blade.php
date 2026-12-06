<aside class="fg-side">
    <h3>Form Components</h3>
    <p>Click or drag a component into the form.</p>

    <template x-for="group in paletteGroups" :key="group.label">
        <div class="fg-group">
            <h4 x-text="group.label"></h4>
            <div class="fg-tiles">
                <template x-for="item in group.items" :key="group.label + item.label">
                    <div
                        draggable="true"
                        @dragstart="onDragStart($event, item)"
                        @click="addComponent(item.type, item)"
                        class="fg-tile"
                    >
                        <span x-html="item.iconSvg"></span>
                        <span x-text="item.label"></span>
                    </div>
                </template>
            </div>
        </div>
    </template>
</aside>
