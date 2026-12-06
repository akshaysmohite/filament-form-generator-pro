const FIELD_CONTAINERS = ['Section', 'Grid', 'Flex', 'Fieldset', 'Group', 'Repeater', 'Tab', 'Step', 'Block'];
const STRUCTURAL = { Tabs: 'Tab', Wizard: 'Step', Builder: 'Block' };
const CONTAINERS = FIELD_CONTAINERS.concat(Object.keys(STRUCTURAL));
const OPTION_TYPES = ['Select', 'Radio', 'CheckboxList', 'ToggleButtons'];
const DATE_TYPES = ['DatePicker', 'DateTimePicker', 'TimePicker'];

const COMPONENTS = {
    Section: 'Filament\\Schemas\\Components\\Section',
    Grid: 'Filament\\Schemas\\Components\\Grid',
    Flex: 'Filament\\Schemas\\Components\\Flex',
    Fieldset: 'Filament\\Schemas\\Components\\Fieldset',
    Group: 'Filament\\Schemas\\Components\\Group',
    Tabs: 'Filament\\Schemas\\Components\\Tabs',
    Tab: 'Filament\\Schemas\\Components\\Tabs\\Tab',
    Wizard: 'Filament\\Schemas\\Components\\Wizard',
    Step: 'Filament\\Schemas\\Components\\Wizard\\Step',
    Callout: 'Filament\\Schemas\\Components\\Callout',
    TextInput: 'Filament\\Forms\\Components\\TextInput',
    Textarea: 'Filament\\Forms\\Components\\Textarea',
    Select: 'Filament\\Forms\\Components\\Select',
    Checkbox: 'Filament\\Forms\\Components\\Checkbox',
    Toggle: 'Filament\\Forms\\Components\\Toggle',
    CheckboxList: 'Filament\\Forms\\Components\\CheckboxList',
    Radio: 'Filament\\Forms\\Components\\Radio',
    DatePicker: 'Filament\\Forms\\Components\\DatePicker',
    DateTimePicker: 'Filament\\Forms\\Components\\DateTimePicker',
    TimePicker: 'Filament\\Forms\\Components\\TimePicker',
    FileUpload: 'Filament\\Forms\\Components\\FileUpload',
    RichEditor: 'Filament\\Forms\\Components\\RichEditor',
    MarkdownEditor: 'Filament\\Forms\\Components\\MarkdownEditor',
    Repeater: 'Filament\\Forms\\Components\\Repeater',
    Builder: 'Filament\\Forms\\Components\\Builder',
    Block: 'Filament\\Forms\\Components\\Builder\\Block',
    TagsInput: 'Filament\\Forms\\Components\\TagsInput',
    KeyValue: 'Filament\\Forms\\Components\\KeyValue',
    ColorPicker: 'Filament\\Forms\\Components\\ColorPicker',
    ToggleButtons: 'Filament\\Forms\\Components\\ToggleButtons',
    Slider: 'Filament\\Forms\\Components\\Slider',
    CodeEditor: 'Filament\\Forms\\Components\\CodeEditor',
    Hidden: 'Filament\\Forms\\Components\\Hidden',
};

const LANGUAGES = {
    php: 'Php',
    javascript: 'JavaScript',
    css: 'Css',
    html: 'Html',
    json: 'Json',
    markdown: 'Markdown',
    sql: 'Sql',
    xml: 'Xml',
    yaml: 'Yaml',
};

const OPERATIONS = { create: 'Create', edit: 'Edit', view: 'View' };

function phpString(value) {
    return "'" + String(value ?? '').replace(/\\/g, '\\\\').replace(/'/g, "\\'") + "'";
}

function splitList(value) {
    return String(value || '')
        .split(',')
        .map((part) => part.trim())
        .filter(Boolean);
}

function inlineList(values) {
    return '[' + values.map((value) => phpString(value)).join(', ') + ']';
}

function className(type, useFqcn) {
    const fqcn = COMPONENTS[type] || `Filament\\Forms\\Components\\${type}`;
    if (useFqcn) {
        return '\\' + fqcn;
    }
    return fqcn.split('\\').pop();
}

function onlyTypes(nodes, types) {
    return (nodes || []).filter((node) => types.includes(node.type));
}

function schemaCall(method, children, level, unit, useFqcn, flags) {
    const indent = unit.repeat(level + 1);
    if (!children.length) {
        return `${indent}->${method}([])`;
    }
    const body = renderList(children, level + 2, unit, useFqcn, flags);
    return `${indent}->${method}([\n${body},\n${indent}])`;
}

function visibilityExpression(rule) {
    const get = `$get(${phpString(rule.field)})`;
    if (rule.operator === 'not_equals') return `${get} !== ${phpString(rule.value || '')}`;
    if (rule.operator === 'filled') return `filled(${get})`;
    if (rule.operator === 'blank') return `blank(${get})`;
    if (rule.operator === 'truthy') return `(bool) ${get}`;
    return `${get} === ${phpString(rule.value || '')}`;
}

function appendChrome(node, lines, level, unit, flags) {
    const indent = unit.repeat(level + 1);
    if (node.columnSpan === 'full') lines.push(`${indent}->columnSpanFull()`);
    else if (parseInt(node.columnSpan, 10) > 1) lines.push(`${indent}->columnSpan(${parseInt(node.columnSpan, 10)})`);
    if (node.grow === false) lines.push(`${indent}->grow(false)`);

    const rule = node.visibleWhen;
    const hasRule = !!(rule && rule.enabled && String(rule.field || '').trim());
    if (node.hidden && !hasRule) lines.push(`${indent}->hidden()`);
    if (hasRule) {
        flags.get = true;
        lines.push(`${indent}->visible(fn (Get $get): bool => ${visibilityExpression(rule)})`);
    }
    const visibleOn = OPERATIONS[String(node.visibleOn || '').toLowerCase()];
    if (visibleOn) {
        flags.operation = true;
        lines.push(`${indent}->visibleOn(Operation::${visibleOn})`);
    }
    const hiddenOn = OPERATIONS[String(node.hiddenOn || '').toLowerCase()];
    if (hiddenOn) {
        flags.operation = true;
        lines.push(`${indent}->hiddenOn(Operation::${hiddenOn})`);
    }
}

function appendIdentity(node, lines, level, unit, withPlaceholder) {
    const indent = unit.repeat(level + 1);
    if (node.label) lines.push(`${indent}->label(${phpString(node.label)})`);
    if (withPlaceholder && node.placeholder) lines.push(`${indent}->placeholder(${phpString(node.placeholder)})`);
    if (node.helperText) lines.push(`${indent}->helperText(${phpString(node.helperText)})`);
}

function appendState(node, lines, level, unit, includeDisabled) {
    const indent = unit.repeat(level + 1);
    if (node.required) lines.push(`${indent}->required()`);
    if (includeDisabled && node.disabled) lines.push(`${indent}->disabled()`);
    if (node.readOnly) lines.push(`${indent}->readOnly()`);
    if (node.default !== undefined && node.default !== '' && node.default !== null) {
        let exported = phpString(node.default);
        if (['Toggle', 'Checkbox'].includes(node.type) && ['1', '0', 'true', 'false'].includes(String(node.default).toLowerCase())) {
            exported = ['1', 'true'].includes(String(node.default).toLowerCase()) ? 'true' : 'false';
        } else if (node.type === 'Slider' && String(node.default).trim() !== '' && !Number.isNaN(Number(node.default))) {
            exported = String(Number(node.default));
        }
        lines.push(`${indent}->default(${exported})`);
    }
    if (node.live) lines.push(`${indent}->live()`);
}

function appendRepeat(node, lines, level, unit) {
    const indent = unit.repeat(level + 1);
    if (node.addActionLabel) lines.push(`${indent}->addActionLabel(${phpString(node.addActionLabel)})`);
    if (node.reorderable === false) lines.push(`${indent}->reorderable(false)`);
    if (node.collapsible) lines.push(`${indent}->collapsible()`);
    if (parseInt(node.minItems, 10) > 0) lines.push(`${indent}->minItems(${parseInt(node.minItems, 10)})`);
    if (parseInt(node.maxItems, 10) > 0) lines.push(`${indent}->maxItems(${parseInt(node.maxItems, 10)})`);
}

function renderNode(node, level, unit, useFqcn, flags) {
    const indent = unit.repeat(level);
    const methodIndent = unit.repeat(level + 1);
    const cls = className(node.type, useFqcn);
    const children = node.children || [];

    if (node.type === 'Section' || node.type === 'Fieldset') {
        const heading = node.type === 'Fieldset' ? (node.label || 'Fieldset') : (node.title || 'Section');
        const lines = [`${indent}${cls}::make(${phpString(heading)})`];
        if (node.description) lines.push(`${methodIndent}->description(${phpString(node.description)})`);
        if (node.icon) lines.push(`${methodIndent}->icon(${phpString(node.icon)})`);
        if (node.collapsible) {
            lines.push(`${methodIndent}->collapsible()`);
            if (node.collapsed) lines.push(`${methodIndent}->collapsed()`);
        }
        if (parseInt(node.columns, 10) > 1) lines.push(`${methodIndent}->columns(${parseInt(node.columns, 10)})`);
        if (node.relationship) lines.push(`${methodIndent}->relationship(${phpString(node.relationship)})`);
        lines.push(schemaCall('schema', children, level, unit, useFqcn, flags));
        appendChrome(node, lines, level, unit, flags);
        return lines.join('\n');
    }

    if (node.type === 'Grid') {
        const lines = [`${indent}${cls}::make(${parseInt(node.columns, 10) || 2})`];
        if (node.relationship) lines.push(`${methodIndent}->relationship(${phpString(node.relationship)})`);
        lines.push(schemaCall('schema', children, level, unit, useFqcn, flags));
        appendChrome(node, lines, level, unit, flags);
        return lines.join('\n');
    }

    if (node.type === 'Flex') {
        const lines = children.length
            ? [`${indent}${cls}::make([\n${renderList(children, level + 1, unit, useFqcn, flags)}\n${indent}])`]
            : [`${indent}${cls}::make([])`];
        if (['sm', 'md', 'lg', 'xl', '2xl'].includes(node.from)) lines.push(`${methodIndent}->from(${phpString(node.from)})`);
        if (node.relationship) lines.push(`${methodIndent}->relationship(${phpString(node.relationship)})`);
        appendChrome(node, lines, level, unit, flags);
        return lines.join('\n');
    }

    if (node.type === 'Group') {
        const lines = [`${indent}${cls}::make()`];
        if (node.relationship) lines.push(`${methodIndent}->relationship(${phpString(node.relationship)})`);
        lines.push(schemaCall('schema', children, level, unit, useFqcn, flags));
        appendChrome(node, lines, level, unit, flags);
        return lines.join('\n');
    }

    if (node.type === 'Tabs') {
        const lines = [`${indent}${cls}::make(${phpString(node.title || 'Tabs')})`];
        lines.push(schemaCall('tabs', onlyTypes(children, ['Tab']), level, unit, useFqcn, flags));
        if (node.persistTab) lines.push(`${methodIndent}->persistTabInQueryString()`);
        appendChrome(node, lines, level, unit, flags);
        return lines.join('\n');
    }

    if (node.type === 'Wizard') {
        const steps = onlyTypes(children, ['Step']);
        const lines = steps.length
            ? [`${indent}${cls}::make([\n${renderList(steps, level + 1, unit, useFqcn, flags)}\n${indent}])`]
            : [`${indent}${cls}::make([])`];
        if (node.skippable) lines.push(`${methodIndent}->skippable()`);
        if (parseInt(node.startOnStep, 10) > 1) lines.push(`${methodIndent}->startOnStep(${parseInt(node.startOnStep, 10)})`);
        appendChrome(node, lines, level, unit, flags);
        return lines.join('\n');
    }

    if (node.type === 'Callout') {
        const lines = [`${indent}${cls}::make(${phpString(node.title || 'Notice')})`];
        if (node.description) lines.push(`${methodIndent}->description(${phpString(node.description)})`);
        if (node.icon) lines.push(`${methodIndent}->icon(${phpString(node.icon)})`);
        if (['info', 'success', 'warning', 'danger'].includes(node.color)) lines.push(`${methodIndent}->color(${phpString(node.color)})`);
        appendChrome(node, lines, level, unit, flags);
        return lines.join('\n');
    }

    if (node.type === 'Tab' || node.type === 'Step') {
        const lines = [`${indent}${cls}::make(${phpString(node.title || node.type)})`];
        if (node.description) lines.push(`${methodIndent}->description(${phpString(node.description)})`);
        if (node.icon) lines.push(`${methodIndent}->icon(${phpString(node.icon)})`);
        lines.push(schemaCall('schema', children, level, unit, useFqcn, flags));
        appendChrome(node, lines, level, unit, flags);
        return lines.join('\n');
    }

    if (node.type === 'Block') {
        const lines = [`${indent}${cls}::make(${phpString(node.name || 'block')})`];
        if (node.label) lines.push(`${methodIndent}->label(${phpString(node.label)})`);
        if (node.icon) lines.push(`${methodIndent}->icon(${phpString(node.icon)})`);
        lines.push(schemaCall('schema', children, level, unit, useFqcn, flags));
        appendChrome(node, lines, level, unit, flags);
        return lines.join('\n');
    }

    if (node.type === 'Builder' || node.type === 'Repeater') {
        const lines = [`${indent}${cls}::make(${phpString(node.name || (node.type === 'Builder' ? 'content' : 'items'))})`];
        appendIdentity(node, lines, level, unit, false);
        if (node.type === 'Builder') {
            lines.push(schemaCall('blocks', onlyTypes(children, ['Block']), level, unit, useFqcn, flags));
        } else {
            lines.push(schemaCall('schema', children, level, unit, useFqcn, flags));
            if (parseInt(node.columns, 10) > 1) lines.push(`${methodIndent}->columns(${parseInt(node.columns, 10)})`);
        }
        appendRepeat(node, lines, level, unit);
        appendState(node, lines, level, unit, false);
        appendChrome(node, lines, level, unit, flags);
        return lines.join('\n');
    }

    const lines = [`${indent}${cls}::make(${phpString(node.name || 'field')})`];
    if (node.type !== 'Hidden') appendIdentity(node, lines, level, unit, true);

    if (node.type === 'TextInput') {
        const subType = node.subType || 'text';
        if (subType === 'email') lines.push(`${methodIndent}->email()`);
        if (subType === 'numeric') lines.push(`${methodIndent}->numeric()`);
        if (subType === 'integer') lines.push(`${methodIndent}->integer()`);
        if (subType === 'password') {
            lines.push(`${methodIndent}->password()`);
            if (node.revealable !== false) lines.push(`${methodIndent}->revealable()`);
        }
        if (subType === 'tel') lines.push(`${methodIndent}->tel()`);
        if (subType === 'url') lines.push(`${methodIndent}->url()`);
        if (node.prefix) lines.push(`${methodIndent}->prefix(${phpString(node.prefix)})`);
        if (node.suffix) lines.push(`${methodIndent}->suffix(${phpString(node.suffix)})`);
    }

    if (node.type === 'Textarea' && node.rows) lines.push(`${methodIndent}->rows(${parseInt(node.rows, 10)})`);
    if (['TextInput', 'Textarea'].includes(node.type)) {
        if (parseInt(node.minLength, 10) > 0) lines.push(`${methodIndent}->minLength(${parseInt(node.minLength, 10)})`);
        if (parseInt(node.maxLength, 10) > 0) lines.push(`${methodIndent}->maxLength(${parseInt(node.maxLength, 10)})`);
    }

    if (OPTION_TYPES.includes(node.type)) {
        if (node.type === 'Select' && node.disabled) lines.push(`${methodIndent}->disabled()`);
        if (node.type === 'Select' && node.multiple) lines.push(`${methodIndent}->multiple()`);
        if (node.type === 'Select' && node.relationship) {
            const args = [];
            if (node.relationshipName) args.push(`name: ${phpString(node.relationshipName)}`);
            if (node.titleAttribute) args.push(`titleAttribute: ${phpString(node.titleAttribute)}`);
            lines.push(`${methodIndent}->relationship(${args.join(', ')})`);
        } else if (node.options?.length) {
            const optionIndent = unit.repeat(level + 2);
            const optionLines = node.options.map((option) => `${optionIndent}${phpString(option.value)} => ${phpString(option.label)}`);
            lines.push(`${methodIndent}->options([\n${optionLines.join(',\n')},\n${methodIndent}])`);
        }
        if (node.searchable) {
            const columns = node.type === 'Select' ? splitList(node.searchColumns) : [];
            lines.push(columns.length ? `${methodIndent}->searchable(${inlineList(columns)})` : `${methodIndent}->searchable()`);
        }
        if (node.type === 'Select' && node.preload) lines.push(`${methodIndent}->preload()`);
        if (node.type === 'Select' && node.native === false) lines.push(`${methodIndent}->native(false)`);
    }

    if (node.type === 'Toggle' && node.onColor) lines.push(`${methodIndent}->onColor(${phpString(node.onColor)})`);
    if (node.type === 'Toggle' && node.inline === false) lines.push(`${methodIndent}->inline(false)`);
    if (['Radio', 'ToggleButtons', 'CheckboxList'].includes(node.type) && node.inline) lines.push(`${methodIndent}->inline()`);
    if (node.type === 'CheckboxList' && parseInt(node.columns, 10) > 1) lines.push(`${methodIndent}->columns(${parseInt(node.columns, 10)})`);

    if (DATE_TYPES.includes(node.type)) {
        if (node.native === false) lines.push(`${methodIndent}->native(false)`);
        if (node.displayFormat) lines.push(`${methodIndent}->displayFormat(${phpString(node.displayFormat)})`);
    }

    if (node.type === 'FileUpload') {
        if (node.image) lines.push(`${methodIndent}->image()`);
        if (node.multiple) lines.push(`${methodIndent}->multiple()`);
        if (node.disk) lines.push(`${methodIndent}->disk(${phpString(node.disk)})`);
        if (node.directory) lines.push(`${methodIndent}->directory(${phpString(node.directory)})`);
        const accepted = splitList(node.acceptedFileTypes);
        if (accepted.length) lines.push(`${methodIndent}->acceptedFileTypes(${inlineList(accepted)})`);
        if (parseInt(node.maxSize, 10) > 0) lines.push(`${methodIndent}->maxSize(${parseInt(node.maxSize, 10)})`);
    }

    if (node.type === 'TagsInput') {
        if (node.separator) lines.push(`${methodIndent}->separator(${phpString(node.separator)})`);
        const suggestions = splitList(node.suggestions);
        if (suggestions.length) lines.push(`${methodIndent}->suggestions(${inlineList(suggestions)})`);
    }

    if (node.type === 'KeyValue') {
        if (node.keyLabel) lines.push(`${methodIndent}->keyLabel(${phpString(node.keyLabel)})`);
        if (node.valueLabel) lines.push(`${methodIndent}->valueLabel(${phpString(node.valueLabel)})`);
    }

    if (node.type === 'Slider') {
        if (node.minValue !== '' && node.maxValue !== '' && !Number.isNaN(Number(node.minValue)) && !Number.isNaN(Number(node.maxValue)) && node.minValue !== undefined && node.maxValue !== undefined && String(node.minValue) !== '' && String(node.maxValue) !== '') {
            lines.push(`${methodIndent}->range(minValue: ${Number(node.minValue)}, maxValue: ${Number(node.maxValue)})`);
        }
        if (Number(node.step) > 0) lines.push(`${methodIndent}->step(${Number(node.step)})`);
    }

    if (node.type === 'CodeEditor') {
        const language = LANGUAGES[String(node.language || '').toLowerCase()];
        if (language) {
            flags.language = true;
            lines.push(`${methodIndent}->language(Language::${language})`);
        }
        if (node.wrap) lines.push(`${methodIndent}->wrap()`);
    }

    appendState(node, lines, level, unit, node.type !== 'Select');
    appendChrome(node, lines, level, unit, flags);
    return lines.join('\n');
}

function renderList(nodes, level, unit, useFqcn, flags) {
    return nodes.map((node) => renderNode(node, level, unit, useFqcn, flags)).join(',\n\n');
}

function collectImports(nodes, bucket) {
    for (const node of nodes) {
        if (COMPONENTS[node.type]) bucket.add('use ' + COMPONENTS[node.type] + ';');
        if (node.children?.length) collectImports(node.children, bucket);
    }
}

function generateCodeLocal(nodes, wrapInMethod = false, useFqcn = false) {
    if (!nodes?.length) {
        return "// No components added yet.\n// Drag components from the palette into the canvas.";
    }

    const unit = '    ';
    const flags = { get: false, operation: false, language: false };
    const body = renderList(nodes, wrapInMethod ? 2 : 1, unit, useFqcn, flags);

    if (useFqcn && !wrapInMethod) {
        return `[\n${body}\n]`;
    }

    const imports = new Set();
    if (!useFqcn) collectImports(nodes, imports);
    if (flags.get && !useFqcn) imports.add('use Filament\\Schemas\\Components\\Utilities\\Get;');
    if (flags.operation && !useFqcn) imports.add('use Filament\\Support\\Enums\\Operation;');
    if (flags.language && !useFqcn) imports.add('use Filament\\Forms\\Components\\CodeEditor\\Enums\\Language;');
    const header = [...imports].sort().join('\n');

    if (!wrapInMethod) {
        return (header ? header + '\n\n' : '') + `[\n${body}\n]`;
    }

    return `use Filament\\Schemas\\Schema;\n${header ? header + '\n' : ''}\npublic static function form(Schema $schema): Schema\n{\n    return $schema\n        ->components([\n${body}\n        ]);\n}\n`;
}

function icon(path) {
    return `<svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="${path}"/></svg>`;
}

export default function formGenerator() {
    return {
        activeTab: 'canvas',
        selectedNodeId: null,
        copied: false,
        dragOverCanvas: false,
        draggingItem: null,
        reorderDragId: null,
        generatedCode: '',
        jsonDraft: '',
        codeToken: 0,
        codeLoading: false,
        isFullscreen: false,
        immersive: false,
        codeSettings: { wrapInMethod: true, useFqcn: false },

        paletteGroups: [
            {
                label: 'Layout',
                items: [
                    { type: 'Section', label: 'Section', iconSvg: icon('M4 6h16M4 10h16M9 14h11M9 18h11M4 14h.01M4 18h.01') },
                    { type: 'Grid', label: 'Grid', iconSvg: icon('M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z') },
                    { type: 'Flex', label: 'Flex', iconSvg: icon('M4 8h16M4 16h10') },
                    { type: 'Fieldset', label: 'Fieldset', iconSvg: icon('M4 7h16v10H4zM8 7V5h8v2') },
                    { type: 'Group', label: 'Group', iconSvg: icon('M5 7h14M5 12h14M5 17h14') },
                    { type: 'Tabs', label: 'Tabs', iconSvg: icon('M4 8h6v4H4zM10 8h10M4 16h16') },
                    { type: 'Wizard', label: 'Wizard', iconSvg: icon('M5 12h4l2-5 2 10 2-5h4') },
                    { type: 'Callout', label: 'Callout', iconSvg: icon('M12 9v4m0 4h.01M12 3a9 9 0 100 18 9 9 0 000-18z') },
                ],
            },
            {
                label: 'Text',
                items: [
                    { type: 'TextInput', subType: 'text', label: 'Text', iconSvg: icon('M4 7h16M4 12h16M4 17h10') },
                    { type: 'TextInput', subType: 'email', label: 'Email', iconSvg: icon('M4 6h16v12H4zM4 7l8 6 8-6') },
                    { type: 'TextInput', subType: 'numeric', label: 'Number', iconSvg: icon('M7 20l4-16m2 16l4-16M6 9h14M4 15h14') },
                    { type: 'TextInput', subType: 'integer', label: 'Integer', iconSvg: icon('M8 7h8M8 12h8M8 17h5') },
                    { type: 'TextInput', subType: 'password', label: 'Password', iconSvg: icon('M8 11V8a4 4 0 118 0v3M6 11h12v9H6z') },
                    { type: 'TextInput', subType: 'tel', label: 'Phone', iconSvg: icon('M8 4h3l1 4-2 1a12 12 0 006 6l1-2 4 1v3a2 2 0 01-2 2A16 16 0 014 6a2 2 0 012-2z') },
                    { type: 'TextInput', subType: 'url', label: 'URL', iconSvg: icon('M10 14a5 5 0 007.07 0l2-2a5 5 0 00-7.07-7.07l-1 1M14 10a5 5 0 00-7.07 0l-2 2a5 5 0 007.07 7.07l1-1') },
                    { type: 'Textarea', label: 'Textarea', iconSvg: icon('M4 6h16M4 10h16M4 14h16M4 18h16') },
                    { type: 'RichEditor', label: 'Rich editor', iconSvg: icon('M5 6h14M5 12h8M5 18h14M16 10l3 2-3 2') },
                    { type: 'MarkdownEditor', label: 'Markdown', iconSvg: icon('M4 6h16v12H4zM7 15V9l2.5 3L12 9v6M16 15l2-3-2-3') },
                    { type: 'CodeEditor', label: 'Code', iconSvg: icon('M8 8l-3 4 3 4M16 8l3 4-3 4M13 6l-2 12') },
                    { type: 'Hidden', label: 'Hidden', iconSvg: icon('M3 12s4-6 9-6 9 6 9 6-4 6-9 6-9-6-9-6zM9.5 12a2.5 2.5 0 105 0 2.5 2.5 0 00-5 0z') },
                ],
            },
            {
                label: 'Choice',
                items: [
                    { type: 'Select', label: 'Select', iconSvg: icon('M6 9l6 6 6-6') },
                    { type: 'Select', label: 'Relationship', relationship: true, iconSvg: icon('M8 7a3 3 0 116 0 3 3 0 01-6 0zM4 19a6 6 0 0116 0') },
                    { type: 'Radio', label: 'Radio', iconSvg: icon('M12 12m-8 0a8 8 0 1016 0 8 8 0 10-16 0M12 12m-3 0a3 3 0 106 0 3 3 0 10-6 0') },
                    { type: 'Checkbox', label: 'Checkbox', iconSvg: icon('M5 12l5 5L20 7') },
                    { type: 'CheckboxList', label: 'Checkbox list', iconSvg: icon('M4 7h4M10 7h10M4 12h4M10 12h10M4 17h4M10 17h10') },
                    { type: 'Toggle', label: 'Toggle', iconSvg: icon('M8 8h8a4 4 0 010 8H8a4 4 0 010-8z') },
                    { type: 'ToggleButtons', label: 'Toggle buttons', iconSvg: icon('M4 9h6v6H4zM14 9h6v6h-6z') },
                ],
            },
            {
                label: 'Dates and files',
                items: [
                    { type: 'DatePicker', label: 'Date', iconSvg: icon('M8 4v3M16 4v3M4 9h16M5 6h14v14H5z') },
                    { type: 'DateTimePicker', label: 'Date time', iconSvg: icon('M8 4v3M16 4v3M4 9h16M12 13v3l2 1') },
                    { type: 'TimePicker', label: 'Time', iconSvg: icon('M12 7v5l3 2M12 4a8 8 0 100 16 8 8 0 000-16z') },
                    { type: 'FileUpload', label: 'File upload', iconSvg: icon('M12 16V6m0 0l-3 3m3-3l3 3M5 18h14') },
                    { type: 'ColorPicker', label: 'Color', iconSvg: icon('M12 3a9 9 0 100 18h1a2 2 0 002-2 2 2 0 012-2h1a4 4 0 000-8h-1') },
                    { type: 'Slider', label: 'Slider', iconSvg: icon('M4 12h16M8 12a2 2 0 11-4 0 2 2 0 014 0z') },
                ],
            },
            {
                label: 'Repeatable',
                items: [
                    { type: 'Repeater', label: 'Repeater', iconSvg: icon('M4 7h16M4 12h16M4 17h10M17 15v4M15 17h4') },
                    { type: 'Builder', label: 'Builder', iconSvg: icon('M4 6h16v4H4zM4 14h10v4H4zM16 14h4v4h-4z') },
                    { type: 'TagsInput', label: 'Tags', iconSvg: icon('M7 7h.01M4 12l8 8 8-8-8-8H4v8z') },
                    { type: 'KeyValue', label: 'Key value', iconSvg: icon('M5 8h6M5 12h6M5 16h6M14 8h5M14 12h5M14 16h5') },
                ],
            },
        ],

        nodes: [],

        init() {
            this.nodes = [];
            this._syncFullscreen = () => this.syncFullscreenState();
            document.addEventListener('fullscreenchange', this._syncFullscreen);
            this.$watch('nodes', () => this.queueCodeRefresh(), { deep: true });
            this.$watch('codeSettings', () => this.queueCodeRefresh(), { deep: true });
            this.queueCodeRefresh();
        },

        get flatNodes() {
            const rows = [];
            const walk = (items, depth, parentId) => {
                for (const node of items || []) {
                    rows.push({ node, depth, parentId });
                    if (node.children?.length) walk(node.children, depth + 1, node.id);
                }
            };
            walk(this.nodes, 0, null);
            return rows;
        },

        get selectedNode() {
            return this.selectedNodeId ? this.findNode(this.nodes, this.selectedNodeId) : null;
        },

        isContainer(type) {
            return CONTAINERS.includes(type);
        },

        childKind(type) {
            return STRUCTURAL[type] || null;
        },

        nodeTitle(node) {
            if (!node) return '';
            if (node.type === 'Grid') return (node.columns || 2) + ' columns';
            if (node.type === 'Flex') return node.from ? 'Flex from ' + node.from : 'Flex';
            if (['Section', 'Tabs', 'Callout', 'Tab', 'Step'].includes(node.type)) return node.title || node.type;
            if (node.type === 'Fieldset') return node.label || 'Fieldset';
            if (node.type === 'Block') return node.label || node.name || 'Block';
            return node.label || node.name || node.type;
        },

        resolveLivewire() {
            if (this.$wire?.generateCode) return this.$wire;
            const host = this.$el?.closest('[wire\\:id]');
            const id = host?.getAttribute('wire:id');
            if (id && window.Livewire?.find) {
                const component = window.Livewire.find(id);
                if (component?.generateCode) return component;
            }
            return null;
        },

        syncFullscreenState() {
            const el = this.$refs.workspace;
            this.isFullscreen = !!el && (document.fullscreenElement === el || this.immersive);
        },

        async toggleFullscreen() {
            const el = this.$refs.workspace;
            if (!el) return;
            if (document.fullscreenElement === el) {
                await document.exitFullscreen();
                this.syncFullscreenState();
                return;
            }
            if (this.immersive) {
                this.immersive = false;
                this.syncFullscreenState();
                return;
            }
            if (typeof el.requestFullscreen === 'function') {
                try {
                    await el.requestFullscreen();
                    this.syncFullscreenState();
                    return;
                } catch (error) {
                    // Fall back to the in-page workspace.
                }
            }
            this.immersive = true;
            this.syncFullscreenState();
        },

        queueCodeRefresh() {
            clearTimeout(this._codeTimer);
            this._codeTimer = setTimeout(() => this.refreshCode(), 120);
        },

        async refreshCode() {
            const token = ++this.codeToken;
            this.codeLoading = true;
            const payload = JSON.parse(JSON.stringify(this.nodes));
            let code = '';
            try {
                const wire = this.resolveLivewire();
                if (wire) {
                    const response = await wire.generateCode(payload, !!this.codeSettings.wrapInMethod, !!this.codeSettings.useFqcn);
                    if (typeof response === 'string' && response.length) code = response;
                }
            } catch (error) {
                code = '';
            }
            if (!code) code = generateCodeLocal(payload, !!this.codeSettings.wrapInMethod, !!this.codeSettings.useFqcn);
            if (token === this.codeToken) {
                this.generatedCode = code;
                this.codeLoading = false;
            }
        },

        totalComponentsCount() {
            let count = 0;
            const walk = (items) => {
                for (const item of items || []) {
                    count += 1;
                    if (item.children?.length) walk(item.children);
                }
            };
            walk(this.nodes);
            return count;
        },

        selectNode(id) {
            this.selectedNodeId = id;
        },

        async showCodeTab() {
            this.activeTab = 'code';
            await this.refreshCode();
        },

        showJsonTab() {
            this.jsonDraft = JSON.stringify(this.nodes, null, 2);
            this.activeTab = 'json';
        },

        freshId() {
            return 'node_' + Math.random().toString(36).slice(2, 11);
        },

        baseNode(type) {
            return {
                id: this.freshId(),
                type,
                columnSpan: '1',
                hidden: false,
                live: false,
                visibleOn: '',
                hiddenOn: '',
                visibleWhen: { enabled: false, field: '', operator: 'equals', value: '' },
            };
        },

        createNode(type, extras = {}) {
            const subType = extras.subType || 'text';
            if (type === 'Section') {
                return { ...this.baseNode(type), title: 'General information', description: '', columns: 2, collapsible: false, collapsed: false, icon: '', relationship: '', children: [] };
            }
            if (type === 'Grid') {
                return { ...this.baseNode(type), columns: 2, relationship: '', children: [] };
            }
            if (type === 'Flex') {
                return { ...this.baseNode(type), from: 'md', relationship: '', children: [] };
            }
            if (type === 'Fieldset') {
                return { ...this.baseNode(type), label: 'Fieldset', columns: 1, relationship: '', children: [] };
            }
            if (type === 'Group') {
                return { ...this.baseNode(type), relationship: '', children: [] };
            }
            if (type === 'Tabs') {
                const node = { ...this.baseNode(type), title: 'Tabs', persistTab: false, children: [] };
                node.children.push(this.createNode('Tab'));
                return node;
            }
            if (type === 'Tab') {
                return { ...this.baseNode(type), title: 'Details', description: '', icon: '', children: [] };
            }
            if (type === 'Wizard') {
                const node = { ...this.baseNode(type), skippable: false, startOnStep: 1, children: [] };
                node.children.push(this.createNode('Step'));
                return node;
            }
            if (type === 'Step') {
                return { ...this.baseNode(type), title: 'Step', description: '', icon: '', children: [] };
            }
            if (type === 'Callout') {
                return { ...this.baseNode(type), title: 'Notice', description: 'Supporting note for this form.', icon: 'heroicon-o-information-circle', color: 'info' };
            }
            if (type === 'Builder') {
                const node = { ...this.baseNode(type), name: 'content', label: 'Content', helperText: '', addActionLabel: 'Add block', reorderable: true, collapsible: true, minItems: '', maxItems: '', children: [] };
                node.children.push(this.createNode('Block'));
                return node;
            }
            if (type === 'Block') {
                return { ...this.baseNode(type), name: 'heading', label: 'Heading', icon: '', children: [] };
            }

            const name = (extras.name || (type === 'Repeater' ? 'items' : type.replace(/[A-Z]/g, (letter) => '_' + letter.toLowerCase()).replace(/^_/, ''))) + '_' + Math.floor(Math.random() * 90 + 10);
            const node = {
                ...this.baseNode(type),
                subType,
                name: extras.name || name,
                label: extras.label || this.humanize(extras.name || type),
                placeholder: '',
                helperText: '',
                required: false,
                disabled: false,
                readOnly: false,
                default: '',
            };

            if (OPTION_TYPES.includes(type)) {
                node.options = [
                    { value: 'option_1', label: 'Option 1' },
                    { value: 'option_2', label: 'Option 2' },
                ];
                node.searchable = false;
            }
            if (type === 'Select') {
                node.multiple = false;
                node.native = true;
                node.preload = false;
                node.relationship = !!extras.relationship;
                node.relationshipName = extras.relationship ? 'author' : '';
                node.titleAttribute = 'name';
                node.searchColumns = '';
                if (extras.relationship) {
                    node.name = 'author_id';
                    node.label = 'Author';
                }
            }
            if (type === 'Toggle') node.onColor = '';
            if (type === 'CheckboxList') node.columns = 1;
            if (DATE_TYPES.includes(type)) {
                node.native = false;
                node.displayFormat = type === 'TimePicker' ? 'H:i' : (type === 'DateTimePicker' ? 'd/m/Y H:i' : 'd/m/Y');
            }
            if (type === 'FileUpload') {
                node.image = false;
                node.multiple = false;
                node.disk = '';
                node.directory = '';
                node.acceptedFileTypes = '';
                node.maxSize = '';
            }
            if (type === 'Repeater') {
                node.addActionLabel = 'Add item';
                node.reorderable = true;
                node.collapsible = false;
                node.columns = 1;
                node.minItems = '';
                node.maxItems = '';
                node.children = [];
            }
            if (type === 'TagsInput') {
                node.separator = '';
                node.suggestions = '';
            }
            if (type === 'KeyValue') {
                node.keyLabel = 'Key';
                node.valueLabel = 'Value';
            }
            if (type === 'Slider') {
                node.minValue = 0;
                node.maxValue = 100;
                node.step = 1;
                node.default = 0;
            }
            if (type === 'CodeEditor') {
                node.language = 'php';
                node.wrap = false;
            }
            if (type === 'Textarea') node.rows = 4;
            if (type === 'TextInput') {
                node.prefix = '';
                node.suffix = '';
                node.minLength = '';
                node.maxLength = '';
                node.minValue = '';
                node.maxValue = '';
                node.revealable = true;
            }
            return node;
        },

        addComponent(type, extras = {}) {
            const node = this.createNode(type, extras);
            this.nodes.push(node);
            this.selectNode(node.id);
        },

        addStructuralChild() {
            const parent = this.selectedNode;
            const kind = parent ? this.childKind(parent.type) : null;
            if (!kind) return;
            parent.children = parent.children || [];
            const child = this.createNode(kind);
            if (kind === 'Step') child.title = 'Step ' + (parent.children.length + 1);
            if (kind === 'Tab') child.title = 'Tab ' + (parent.children.length + 1);
            if (kind === 'Block') {
                child.name = 'block_' + (parent.children.length + 1);
                child.label = 'Block ' + (parent.children.length + 1);
            }
            parent.children.push(child);
            this.selectNode(child.id);
        },

        acceptsChild(container, child) {
            if (!container || !this.isContainer(container.type)) return false;
            const only = this.childKind(container.type);
            if (only) return child.type === only;
            return !['Tab', 'Step', 'Block'].includes(child.type);
        },

        deleteNode(id) {
            this.nodes = this.removeNode(this.nodes, id);
            if (this.selectedNodeId === id) this.selectedNodeId = null;
        },

        removeNode(items, id) {
            return (items || []).filter((item) => item.id !== id).map((item) => {
                if (!item.children) return item;
                return { ...item, children: this.removeNode(item.children, id) };
            });
        },

        duplicateNode(id) {
            const located = this.duplicateInTree(this.nodes, id);
            if (!located.found) return;
            this.nodes = located.nodes;
            this.selectNode(located.newId);
        },

        duplicateInTree(items, id) {
            const next = [];
            let found = false;
            let newId = null;
            for (const item of items) {
                if (item.children?.length && !found) {
                    const childResult = this.duplicateInTree(item.children, id);
                    if (childResult.found) {
                        next.push({ ...item, children: childResult.nodes });
                        found = true;
                        newId = childResult.newId;
                        continue;
                    }
                }
                next.push(item);
                if (!found && item.id === id) {
                    const clone = this.cloneNode(item);
                    next.push(clone);
                    found = true;
                    newId = clone.id;
                }
            }
            return { nodes: next, found, newId };
        },

        cloneNode(node) {
            const clone = JSON.parse(JSON.stringify(node));
            const assign = (item, rename) => {
                item.id = this.freshId();
                if (rename && item.name) item.name = item.name + '_copy';
                (item.children || []).forEach((child) => assign(child, false));
            };
            assign(clone, true);
            return clone;
        },

        clearAll() {
            if (confirm('Clear the entire form canvas?')) {
                this.nodes = [];
                this.selectedNodeId = null;
            }
        },

        addOptionToSelected() {
            if (!this.selectedNode) return;
            this.selectedNode.options = this.selectedNode.options || [];
            const index = this.selectedNode.options.length + 1;
            this.selectedNode.options.push({ value: 'option_' + index, label: 'Option ' + index });
        },

        removeOptionFromSelected(index) {
            this.selectedNode?.options?.splice(index, 1);
        },

        onDragStart(event, item) {
            this.draggingItem = { type: item.type, subType: item.subType || 'text', relationship: !!item.relationship };
            this.reorderDragId = null;
            event.dataTransfer.setData('text/plain', item.type);
            event.dataTransfer.effectAllowed = 'copy';
        },

        onDropOnCanvas() {
            this.dragOverCanvas = false;
            if (this.reorderDragId) {
                this.reorderDragId = null;
                return;
            }
            if (this.draggingItem) {
                this.addComponent(this.draggingItem.type, this.draggingItem);
                this.draggingItem = null;
            }
        },

        onNodeReorderStart(event, nodeId) {
            this.reorderDragId = nodeId;
            this.draggingItem = null;
            event.dataTransfer.setData('text/plain', nodeId);
            event.dataTransfer.effectAllowed = 'move';
        },

        onDropBefore(targetId) {
            const dragId = this.reorderDragId;
            this.reorderDragId = null;
            if (!dragId || dragId === targetId) return;
            const moving = this.findNode(this.nodes, dragId);
            if (!moving || this.containsNode(moving, targetId)) return;
            const extracted = this.extractNode(this.nodes, dragId);
            if (!extracted.found || !this.insertBefore(extracted.nodes, targetId, extracted.found)) return;
            this.nodes = extracted.nodes;
            this.selectNode(dragId);
        },

        onDropInside(containerId) {
            const container = this.findNode(this.nodes, containerId);
            if (this.draggingItem) {
                const candidate = this.createNode(this.draggingItem.type, this.draggingItem);
                if (container && this.acceptsChild(container, candidate)) {
                    container.children = container.children || [];
                    container.children.push(candidate);
                    this.selectNode(candidate.id);
                }
                this.draggingItem = null;
                return;
            }
            const dragId = this.reorderDragId;
            this.reorderDragId = null;
            if (!dragId || dragId === containerId) return;
            const moving = this.findNode(this.nodes, dragId);
            if (!moving || !container || !this.acceptsChild(container, moving) || this.containsNode(moving, containerId)) return;
            const extracted = this.extractNode(this.nodes, dragId);
            const target = this.findNode(extracted.nodes, containerId);
            if (!extracted.found || !target) return;
            target.children = [...(target.children || []), extracted.found];
            this.nodes = extracted.nodes;
            this.selectNode(dragId);
        },

        extractNode(items, id) {
            const next = [];
            let found = null;
            for (const item of items) {
                if (item.id === id) {
                    found = item;
                    continue;
                }
                if (item.children && !found) {
                    const child = this.extractNode(item.children, id);
                    if (child.found) {
                        next.push({ ...item, children: child.nodes });
                        found = child.found;
                        continue;
                    }
                }
                next.push(item);
            }
            return { nodes: next, found };
        },

        insertBefore(items, targetId, node) {
            const index = items.findIndex((item) => item.id === targetId);
            if (index >= 0) {
                items.splice(index, 0, node);
                return true;
            }
            for (const item of items) {
                if (item.children && this.insertBefore(item.children, targetId, node)) return true;
            }
            return false;
        },

        findNode(items, id) {
            for (const item of items || []) {
                if (item.id === id) return item;
                const nested = this.findNode(item.children, id);
                if (nested) return nested;
            }
            return null;
        },

        containsNode(node, id) {
            if (!node) return false;
            if (node.id === id) return true;
            return (node.children || []).some((child) => this.containsNode(child, id));
        },

        normalizeNodes(items) {
            return (items || []).map((item) => ({
                ...item,
                columnSpan: item.columnSpan || '1',
                visibleOn: item.visibleOn || '',
                hiddenOn: item.hiddenOn || '',
                visibleWhen: item.visibleWhen || { enabled: false, field: '', operator: 'equals', value: '' },
                children: item.children ? this.normalizeNodes(item.children) : item.children,
            }));
        },

        loadJsonFromInput() {
            try {
                const parsed = JSON.parse(this.jsonDraft);
                if (!Array.isArray(parsed)) throw new Error('Schema must be an array.');
                this.nodes = this.normalizeNodes(parsed);
                this.selectedNodeId = null;
                this.activeTab = 'canvas';
            } catch (error) {
                alert('Invalid JSON schema.');
            }
        },

        async copyPhpCode() {
            await this.refreshCode();
            await navigator.clipboard.writeText(this.generatedCode);
            this.copied = true;
            setTimeout(() => { this.copied = false; }, 2500);
        },

        humanize(value) {
            return String(value)
                .replace(/([a-z])([A-Z])/g, '$1 $2')
                .replace(/[_-]+/g, ' ')
                .replace(/\b\w/g, (letter) => letter.toUpperCase());
        },
    };
}
