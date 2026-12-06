<div class="fg-inspector max-h-[48rem] overflow-y-auto border-t border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-950">
    <div class="mb-3 flex items-center justify-between border-b border-gray-200 pb-2 dark:border-gray-800">
        <h3 class="text-sm font-semibold">Settings</h3>
        <span x-show="selectedNode" class="rounded bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700" x-text="selectedNode?.type"></span>
    </div>

    <div x-show="!selectedNode" class="py-10 text-center text-xs text-gray-400">Select a component to edit it.</div>

    <div x-show="selectedNode" class="flex flex-col gap-3">
        <template x-if="selectedNode && ['Section', 'Tabs', 'Callout', 'Tab', 'Step'].includes(selectedNode.type)">
            <label><span class="fg-label">Title</span><input class="fg-field" type="text" x-model="selectedNode.title" /></label>
        </template>
        <template x-if="selectedNode && ['Section', 'Callout', 'Tab', 'Step'].includes(selectedNode.type)">
            <label><span class="fg-label">Description</span><input class="fg-field" type="text" x-model="selectedNode.description" /></label>
        </template>
        <template x-if="selectedNode && ['Section', 'Callout', 'Tab', 'Step', 'Block'].includes(selectedNode.type)">
            <label><span class="fg-label">Icon</span><input class="fg-field" type="text" x-model="selectedNode.icon" placeholder="heroicon-o-user" /></label>
        </template>
        <template x-if="selectedNode && selectedNode.type === 'Callout'">
            <label>
                <span class="fg-label">Color</span>
                <select class="fg-field" x-model="selectedNode.color">
                    <option value="info">Info</option>
                    <option value="success">Success</option>
                    <option value="warning">Warning</option>
                    <option value="danger">Danger</option>
                </select>
            </label>
        </template>
        <template x-if="selectedNode && ['Section', 'Grid', 'Repeater', 'CheckboxList'].includes(selectedNode.type)">
            <label>
                <span class="fg-label">Columns</span>
                <select class="fg-field" x-model="selectedNode.columns">
                    <option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option>
                </select>
            </label>
        </template>
        <template x-if="selectedNode && selectedNode.type === 'Flex'">
            <label>
                <span class="fg-label">Stack until</span>
                <select class="fg-field" x-model="selectedNode.from">
                    <option value="">Always stacked</option>
                    <option value="sm">sm</option><option value="md">md</option><option value="lg">lg</option><option value="xl">xl</option><option value="2xl">2xl</option>
                </select>
            </label>
        </template>
        <template x-if="selectedNode && selectedNode.type === 'Section'">
            <div class="flex flex-col gap-2">
                <label class="fg-check"><input type="checkbox" x-model="selectedNode.collapsible" /> Collapsible</label>
                <label class="fg-check" x-show="selectedNode.collapsible"><input type="checkbox" x-model="selectedNode.collapsed" /> Start collapsed</label>
            </div>
        </template>
        <template x-if="selectedNode && ['Section', 'Grid', 'Flex', 'Fieldset', 'Group'].includes(selectedNode.type)">
            <label><span class="fg-label">Save into relationship</span><input class="fg-field" type="text" x-model="selectedNode.relationship" placeholder="metadata" /></label>
        </template>
        <template x-if="selectedNode && selectedNode.type === 'Tabs'">
            <label class="fg-check"><input type="checkbox" x-model="selectedNode.persistTab" /> Persist the active tab in the query string</label>
        </template>
        <template x-if="selectedNode && selectedNode.type === 'Wizard'">
            <div class="flex flex-col gap-2">
                <label class="fg-check"><input type="checkbox" x-model="selectedNode.skippable" /> Skippable steps</label>
                <label><span class="fg-label">Start on step</span><input class="fg-field" type="number" min="1" x-model="selectedNode.startOnStep" /></label>
            </div>
        </template>
        <template x-if="selectedNode && childKind(selectedNode.type)">
            <button type="button" @click="addStructuralChild()" class="rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-800" x-text="'Add ' + childKind(selectedNode.type)"></button>
        </template>

        <template x-if="selectedNode && !['Section','Grid','Flex','Group','Tabs','Tab','Wizard','Step','Callout'].includes(selectedNode.type)">
            <div class="flex flex-col gap-3">
                <template x-if="selectedNode.type !== 'Fieldset'">
                    <label><span class="fg-label" x-text="selectedNode.type === 'Block' ? 'Block name' : 'Field name'"></span><input class="fg-field font-mono text-xs" type="text" x-model="selectedNode.name" /></label>
                </template>
                <label><span class="fg-label">Label</span><input class="fg-field" type="text" x-model="selectedNode.label" /></label>
            </div>
        </template>

        <template x-if="selectedNode && ['TextInput','Textarea','Select','RichEditor','MarkdownEditor','CodeEditor','TagsInput','KeyValue'].includes(selectedNode.type)">
            <div class="flex flex-col gap-3">
                <label x-show="['TextInput','Textarea','Select'].includes(selectedNode.type)"><span class="fg-label">Placeholder</span><input class="fg-field" type="text" x-model="selectedNode.placeholder" /></label>
                <label><span class="fg-label">Helper text</span><input class="fg-field" type="text" x-model="selectedNode.helperText" /></label>
            </div>
        </template>

        <template x-if="selectedNode && selectedNode.type === 'TextInput'">
            <div class="flex flex-col gap-3">
                <label>
                    <span class="fg-label">Input type</span>
                    <select class="fg-field" x-model="selectedNode.subType">
                        <option value="text">Text</option><option value="email">Email</option><option value="numeric">Numeric</option>
                        <option value="integer">Integer</option><option value="password">Password</option><option value="tel">Telephone</option><option value="url">URL</option>
                    </select>
                </label>
                <div class="grid grid-cols-2 gap-2">
                    <label><span class="fg-label">Prefix</span><input class="fg-field" type="text" x-model="selectedNode.prefix" /></label>
                    <label><span class="fg-label">Suffix</span><input class="fg-field" type="text" x-model="selectedNode.suffix" /></label>
                    <label><span class="fg-label">Min length</span><input class="fg-field" type="number" x-model="selectedNode.minLength" /></label>
                    <label><span class="fg-label">Max length</span><input class="fg-field" type="number" x-model="selectedNode.maxLength" /></label>
                </div>
                <div class="grid grid-cols-2 gap-2" x-show="selectedNode.subType === 'numeric'">
                    <label><span class="fg-label">Min</span><input class="fg-field" type="number" x-model="selectedNode.minValue" /></label>
                    <label><span class="fg-label">Max</span><input class="fg-field" type="number" x-model="selectedNode.maxValue" /></label>
                </div>
            </div>
        </template>

        <template x-if="selectedNode && selectedNode.type === 'Textarea'">
            <div class="grid grid-cols-3 gap-2">
                <label><span class="fg-label">Rows</span><input class="fg-field" type="number" min="2" x-model="selectedNode.rows" /></label>
                <label><span class="fg-label">Min</span><input class="fg-field" type="number" x-model="selectedNode.minLength" /></label>
                <label><span class="fg-label">Max</span><input class="fg-field" type="number" x-model="selectedNode.maxLength" /></label>
            </div>
        </template>

        <template x-if="selectedNode && ['Select','Radio','CheckboxList','ToggleButtons'].includes(selectedNode.type) && !selectedNode.relationship">
            <div class="border-t border-gray-200 pt-3 dark:border-gray-800">
                <div class="mb-2 flex items-center justify-between">
                    <span class="fg-label mb-0">Options</span>
                    <button type="button" @click="addOptionToSelected()" class="text-[11px] font-semibold text-amber-700">Add option</button>
                </div>
                <template x-for="(opt, optIdx) in (selectedNode.options || [])" :key="optIdx">
                    <div class="mb-1 flex gap-1">
                        <input class="fg-field font-mono text-xs" placeholder="Value" x-model="opt.value" />
                        <input class="fg-field text-xs" placeholder="Label" x-model="opt.label" />
                        <button type="button" @click="removeOptionFromSelected(optIdx)" class="px-1 text-gray-400">×</button>
                    </div>
                </template>
            </div>
        </template>

        <template x-if="selectedNode && selectedNode.type === 'Select'">
            <div class="flex flex-col gap-2">
                <label class="fg-check"><input type="checkbox" x-model="selectedNode.searchable" /> Searchable</label>
                <label class="fg-check"><input type="checkbox" x-model="selectedNode.multiple" /> Multiple</label>
                <label class="fg-check"><input type="checkbox" x-model="selectedNode.native" /> Native select</label>
                <label class="fg-check"><input type="checkbox" x-model="selectedNode.relationship" /> BelongsTo relationship</label>
                <template x-if="selectedNode.relationship">
                    <div class="flex flex-col gap-2">
                        <label><span class="fg-label">Relationship name</span><input class="fg-field" type="text" x-model="selectedNode.relationshipName" placeholder="author" /></label>
                        <label><span class="fg-label">Title attribute</span><input class="fg-field" type="text" x-model="selectedNode.titleAttribute" placeholder="name" /></label>
                        <label><span class="fg-label">Search columns</span><input class="fg-field" type="text" x-model="selectedNode.searchColumns" placeholder="name, email" /></label>
                        <label class="fg-check"><input type="checkbox" x-model="selectedNode.preload" /> Preload options</label>
                    </div>
                </template>
            </div>
        </template>

        <template x-if="selectedNode && ['Radio','ToggleButtons','CheckboxList'].includes(selectedNode.type)">
            <label class="fg-check"><input type="checkbox" x-model="selectedNode.inline" /> Inline</label>
        </template>
        <template x-if="selectedNode && selectedNode.type === 'Toggle'">
            <label><span class="fg-label">On color</span><input class="fg-field" type="text" x-model="selectedNode.onColor" placeholder="success" /></label>
        </template>

        <template x-if="selectedNode && ['DatePicker','DateTimePicker','TimePicker'].includes(selectedNode.type)">
            <div class="flex flex-col gap-2">
                <label class="fg-check"><input type="checkbox" x-model="selectedNode.native" /> Native browser picker</label>
                <label><span class="fg-label">Display format</span><input class="fg-field" type="text" x-model="selectedNode.displayFormat" /></label>
            </div>
        </template>

        <template x-if="selectedNode && selectedNode.type === 'FileUpload'">
            <div class="flex flex-col gap-2">
                <label class="fg-check"><input type="checkbox" x-model="selectedNode.image" /> Images only</label>
                <label class="fg-check"><input type="checkbox" x-model="selectedNode.multiple" /> Multiple files</label>
                <label><span class="fg-label">Disk</span><input class="fg-field" type="text" x-model="selectedNode.disk" placeholder="public" /></label>
                <label><span class="fg-label">Directory</span><input class="fg-field" type="text" x-model="selectedNode.directory" placeholder="avatars" /></label>
                <label><span class="fg-label">Accepted MIME types</span><input class="fg-field" type="text" x-model="selectedNode.acceptedFileTypes" placeholder="image/png, application/pdf" /></label>
                <label><span class="fg-label">Max size (KB)</span><input class="fg-field" type="number" x-model="selectedNode.maxSize" /></label>
            </div>
        </template>

        <template x-if="selectedNode && ['Repeater','Builder'].includes(selectedNode.type)">
            <div class="flex flex-col gap-2">
                <label><span class="fg-label">Add button label</span><input class="fg-field" type="text" x-model="selectedNode.addActionLabel" /></label>
                <div class="grid grid-cols-2 gap-2">
                    <label><span class="fg-label">Min items</span><input class="fg-field" type="number" x-model="selectedNode.minItems" /></label>
                    <label><span class="fg-label">Max items</span><input class="fg-field" type="number" x-model="selectedNode.maxItems" /></label>
                </div>
                <label class="fg-check"><input type="checkbox" x-model="selectedNode.reorderable" /> Reorderable</label>
                <label class="fg-check"><input type="checkbox" x-model="selectedNode.collapsible" /> Collapsible items</label>
            </div>
        </template>

        <template x-if="selectedNode && selectedNode.type === 'TagsInput'">
            <div class="flex flex-col gap-2">
                <label><span class="fg-label">Separator</span><input class="fg-field" type="text" x-model="selectedNode.separator" placeholder="Leave empty for JSON" /></label>
                <label><span class="fg-label">Suggestions</span><input class="fg-field" type="text" x-model="selectedNode.suggestions" placeholder="laravel, filament" /></label>
            </div>
        </template>
        <template x-if="selectedNode && selectedNode.type === 'KeyValue'">
            <div class="grid grid-cols-2 gap-2">
                <label><span class="fg-label">Key label</span><input class="fg-field" type="text" x-model="selectedNode.keyLabel" /></label>
                <label><span class="fg-label">Value label</span><input class="fg-field" type="text" x-model="selectedNode.valueLabel" /></label>
            </div>
        </template>
        <template x-if="selectedNode && selectedNode.type === 'Slider'">
            <div class="grid grid-cols-3 gap-2">
                <label><span class="fg-label">Min</span><input class="fg-field" type="number" x-model="selectedNode.minValue" /></label>
                <label><span class="fg-label">Max</span><input class="fg-field" type="number" x-model="selectedNode.maxValue" /></label>
                <label><span class="fg-label">Step</span><input class="fg-field" type="number" x-model="selectedNode.step" /></label>
            </div>
        </template>
        <template x-if="selectedNode && selectedNode.type === 'CodeEditor'">
            <div class="flex flex-col gap-2">
                <label>
                    <span class="fg-label">Language</span>
                    <select class="fg-field" x-model="selectedNode.language">
                        <option value="">None</option>
                        <option value="php">PHP</option><option value="javascript">JavaScript</option><option value="css">CSS</option>
                        <option value="html">HTML</option><option value="json">JSON</option><option value="markdown">Markdown</option>
                        <option value="sql">SQL</option><option value="xml">XML</option><option value="yaml">YAML</option>
                    </select>
                </label>
                <label class="fg-check"><input type="checkbox" x-model="selectedNode.wrap" /> Wrap long lines</label>
            </div>
        </template>

        <template x-if="selectedNode && !['Callout','Tabs','Wizard','Tab','Step','Block','Section','Grid','Flex','Fieldset','Group'].includes(selectedNode.type)">
            <div class="flex flex-col gap-2 border-t border-gray-200 pt-3 dark:border-gray-800">
                <label><span class="fg-label">Default</span><input class="fg-field" type="text" x-model="selectedNode.default" /></label>
                <label class="fg-check"><input type="checkbox" x-model="selectedNode.required" /> Required</label>
                <label class="fg-check"><input type="checkbox" x-model="selectedNode.disabled" /> Disabled</label>
                <label class="fg-check"><input type="checkbox" x-model="selectedNode.readOnly" /> Read only</label>
                <label class="fg-check"><input type="checkbox" x-model="selectedNode.live" /> Live</label>
            </div>
        </template>

        <template x-if="selectedNode">
            <div class="flex flex-col gap-2 border-t border-gray-200 pt-3 dark:border-gray-800">
                <label>
                    <span class="fg-label">Column span</span>
                    <select class="fg-field" x-model="selectedNode.columnSpan">
                        <option value="1">1</option><option value="2">2</option><option value="full">Full</option>
                    </select>
                </label>
                <label class="fg-check"><input type="checkbox" x-model="selectedNode.hidden" /> Hidden</label>
                <label>
                    <span class="fg-label">Visible on</span>
                    <select class="fg-field" x-model="selectedNode.visibleOn">
                        <option value="">Any operation</option>
                        <option value="create">Create</option><option value="edit">Edit</option><option value="view">View</option>
                    </select>
                </label>
                <label>
                    <span class="fg-label">Hidden on</span>
                    <select class="fg-field" x-model="selectedNode.hiddenOn">
                        <option value="">Never</option>
                        <option value="create">Create</option><option value="edit">Edit</option><option value="view">View</option>
                    </select>
                </label>
                <label class="fg-check"><input type="checkbox" x-model="selectedNode.visibleWhen.enabled" /> Visible when another field matches</label>
                <template x-if="selectedNode.visibleWhen && selectedNode.visibleWhen.enabled">
                    <div class="flex flex-col gap-2">
                        <label><span class="fg-label">Field name</span><input class="fg-field font-mono text-xs" type="text" x-model="selectedNode.visibleWhen.field" placeholder="status" /></label>
                        <label>
                            <span class="fg-label">Operator</span>
                            <select class="fg-field" x-model="selectedNode.visibleWhen.operator">
                                <option value="equals">Equals</option>
                                <option value="not_equals">Does not equal</option>
                                <option value="filled">Is filled</option>
                                <option value="blank">Is blank</option>
                                <option value="truthy">Is truthy</option>
                            </select>
                        </label>
                        <label x-show="['equals','not_equals'].includes(selectedNode.visibleWhen.operator)"><span class="fg-label">Value</span><input class="fg-field" type="text" x-model="selectedNode.visibleWhen.value" /></label>
                        <p class="text-[11px] leading-4 text-gray-500">Mark the watched field as live so the form refreshes when it changes.</p>
                    </div>
                </template>
            </div>
        </template>
    </div>
</div>
