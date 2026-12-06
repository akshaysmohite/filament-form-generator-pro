<?php

namespace Akshay\FilamentFormGeneratorPro\Services;

class CodeGenerator
{
    protected string $importStyle;

    protected int $indentSpaces;

    protected string $indentUnit;

    protected bool $usesGet = false;

    protected bool $usesOperation = false;

    protected bool $usesLanguage = false;

    /** @var array<string, string> */
    protected const COMPONENTS = [
        'Section' => 'Filament\\Schemas\\Components\\Section',
        'Grid' => 'Filament\\Schemas\\Components\\Grid',
        'Flex' => 'Filament\\Schemas\\Components\\Flex',
        'Fieldset' => 'Filament\\Schemas\\Components\\Fieldset',
        'Group' => 'Filament\\Schemas\\Components\\Group',
        'Tabs' => 'Filament\\Schemas\\Components\\Tabs',
        'Tab' => 'Filament\\Schemas\\Components\\Tabs\\Tab',
        'Wizard' => 'Filament\\Schemas\\Components\\Wizard',
        'Step' => 'Filament\\Schemas\\Components\\Wizard\\Step',
        'Callout' => 'Filament\\Schemas\\Components\\Callout',
        'TextInput' => 'Filament\\Forms\\Components\\TextInput',
        'Textarea' => 'Filament\\Forms\\Components\\Textarea',
        'Select' => 'Filament\\Forms\\Components\\Select',
        'Checkbox' => 'Filament\\Forms\\Components\\Checkbox',
        'Toggle' => 'Filament\\Forms\\Components\\Toggle',
        'CheckboxList' => 'Filament\\Forms\\Components\\CheckboxList',
        'Radio' => 'Filament\\Forms\\Components\\Radio',
        'DatePicker' => 'Filament\\Forms\\Components\\DatePicker',
        'DateTimePicker' => 'Filament\\Forms\\Components\\DateTimePicker',
        'TimePicker' => 'Filament\\Forms\\Components\\TimePicker',
        'FileUpload' => 'Filament\\Forms\\Components\\FileUpload',
        'RichEditor' => 'Filament\\Forms\\Components\\RichEditor',
        'MarkdownEditor' => 'Filament\\Forms\\Components\\MarkdownEditor',
        'Repeater' => 'Filament\\Forms\\Components\\Repeater',
        'Builder' => 'Filament\\Forms\\Components\\Builder',
        'Block' => 'Filament\\Forms\\Components\\Builder\\Block',
        'TagsInput' => 'Filament\\Forms\\Components\\TagsInput',
        'KeyValue' => 'Filament\\Forms\\Components\\KeyValue',
        'ColorPicker' => 'Filament\\Forms\\Components\\ColorPicker',
        'ToggleButtons' => 'Filament\\Forms\\Components\\ToggleButtons',
        'Slider' => 'Filament\\Forms\\Components\\Slider',
        'CodeEditor' => 'Filament\\Forms\\Components\\CodeEditor',
        'Hidden' => 'Filament\\Forms\\Components\\Hidden',
    ];

    /** @var array<string, string> */
    protected const LANGUAGES = [
        'php' => 'Php',
        'javascript' => 'JavaScript',
        'css' => 'Css',
        'html' => 'Html',
        'json' => 'Json',
        'markdown' => 'Markdown',
        'sql' => 'Sql',
        'xml' => 'Xml',
        'yaml' => 'Yaml',
    ];

    /** @var array<string, string> */
    protected const OPERATIONS = [
        'create' => 'Create',
        'edit' => 'Edit',
        'view' => 'View',
    ];

    /** @var array<int, string> */
    protected const BREAKPOINTS = ['sm', 'md', 'lg', 'xl', '2xl'];

    public function __construct(string $importStyle = 'imported', int $indentSpaces = 4)
    {
        $this->importStyle = $importStyle;
        $this->indentSpaces = $indentSpaces;
        $this->indentUnit = str_repeat(' ', max(1, $this->indentSpaces));
    }

    public function generate(array $nodes, bool $wrapInMethod = false): string
    {
        $this->usesGet = false;
        $this->usesOperation = false;
        $this->usesLanguage = false;

        if ($nodes === []) {
            return "// No components added yet.\n// Drag components from the palette into the canvas.";
        }

        $baseIndent = $wrapInMethod ? 2 : 1;
        $schemaLines = $this->renderNodes($nodes, $baseIndent);

        if (! $wrapInMethod) {
            $imports = $this->renderImports($nodes);
            $output = $imports !== '' ? $imports . "\n\n" : '';
            $output .= "[\n" . $schemaLines . "\n]";

            return $output;
        }

        $methodIndent = $this->indentUnit;
        $bodyIndent = str_repeat($this->indentUnit, 2);
        $imports = $this->renderImports($nodes, true);

        $code = "use Filament\\Schemas\\Schema;\n";
        if ($imports !== '') {
            $code .= $imports . "\n";
        }
        $code .= "\n";
        $code .= "public static function form(Schema \$schema): Schema\n";
        $code .= "{\n";
        $code .= "{$methodIndent}return \$schema\n";
        $code .= "{$bodyIndent}->components([\n";
        $code .= $schemaLines . "\n";
        $code .= "{$bodyIndent}]);\n";
        $code .= "}\n";

        return $code;
    }

    protected function renderNodes(array $nodes, int $level): string
    {
        $rendered = [];

        foreach ($nodes as $node) {
            if (! is_array($node)) {
                continue;
            }

            $rendered[] = $this->renderNode($node, $level);
        }

        return implode(",\n\n", $rendered);
    }

    protected function renderNode(array $node, int $level): string
    {
        $type = $node['type'] ?? 'TextInput';
        $indent = str_repeat($this->indentUnit, $level);
        $methodIndent = str_repeat($this->indentUnit, $level + 1);
        $class = $this->className($type);

        return match ($type) {
            'Section', 'Fieldset' => $this->renderHeadedContainer($node, $class, $indent, $methodIndent, $level),
            'Grid' => $this->renderGrid($node, $class, $indent, $methodIndent, $level),
            'Flex' => $this->renderFlex($node, $class, $indent, $methodIndent, $level),
            'Group' => $this->renderGroup($node, $class, $indent, $methodIndent, $level),
            'Tabs' => $this->renderTabs($node, $class, $indent, $methodIndent, $level),
            'Wizard' => $this->renderWizard($node, $class, $indent, $methodIndent, $level),
            'Callout' => $this->renderCallout($node, $class, $indent, $methodIndent),
            'Tab', 'Step' => $this->renderNamedStep($node, $class, $indent, $methodIndent, $level),
            'Block' => $this->renderBlock($node, $class, $indent, $methodIndent, $level),
            'Builder' => $this->renderBuilder($node, $class, $indent, $methodIndent, $level),
            'Repeater' => $this->renderRepeater($node, $class, $indent, $methodIndent, $level),
            default => $this->renderField($node, $class, $indent, $methodIndent, $level),
        };
    }

    protected function renderHeadedContainer(array $node, string $class, string $indent, string $methodIndent, int $level): string
    {
        $heading = $node['type'] === 'Fieldset'
            ? ($node['label'] ?? 'Fieldset')
            : ($node['title'] ?? 'Section');

        $lines = ["{$indent}{$class}::make(" . $this->phpString($heading) . ")"];

        if (! empty($node['description'])) {
            $lines[] = "{$methodIndent}->description(" . $this->phpString($node['description']) . ")";
        }

        if (! empty($node['icon'])) {
            $lines[] = "{$methodIndent}->icon(" . $this->phpString($node['icon']) . ")";
        }

        if (! empty($node['collapsible'])) {
            $lines[] = "{$methodIndent}->collapsible()";
            if (! empty($node['collapsed'])) {
                $lines[] = "{$methodIndent}->collapsed()";
            }
        }

        if (! empty($node['columns']) && (int) $node['columns'] > 1) {
            $lines[] = "{$methodIndent}->columns(" . (int) $node['columns'] . ")";
        }

        $this->appendRelationship($node, $lines, $methodIndent);
        $lines[] = $this->schemaCall('schema', $node['children'] ?? [], $methodIndent, $level);
        $this->appendChrome($node, $lines, $methodIndent);

        return implode("\n", $lines);
    }

    protected function renderGrid(array $node, string $class, string $indent, string $methodIndent, int $level): string
    {
        $columns = max(1, (int) ($node['columns'] ?? 2));
        $lines = ["{$indent}{$class}::make({$columns})"];
        $this->appendRelationship($node, $lines, $methodIndent);
        $lines[] = $this->schemaCall('schema', $node['children'] ?? [], $methodIndent, $level);
        $this->appendChrome($node, $lines, $methodIndent);

        return implode("\n", $lines);
    }

    protected function renderFlex(array $node, string $class, string $indent, string $methodIndent, int $level): string
    {
        $lines = ["{$indent}{$class}::make(["];
        $children = $node['children'] ?? [];

        if ($children !== []) {
            $lines[] = $this->renderNodes($children, $level + 1);
            $lines[] = "{$indent}])";
        } else {
            $lines = ["{$indent}{$class}::make([])"];
        }

        $from = $node['from'] ?? '';
        if (in_array($from, self::BREAKPOINTS, true)) {
            $lines[] = "{$methodIndent}->from(" . $this->phpString($from) . ")";
        }

        $this->appendRelationship($node, $lines, $methodIndent);
        $this->appendChrome($node, $lines, $methodIndent);

        return implode("\n", $lines);
    }

    protected function renderGroup(array $node, string $class, string $indent, string $methodIndent, int $level): string
    {
        $lines = ["{$indent}{$class}::make()"];
        $this->appendRelationship($node, $lines, $methodIndent);
        $lines[] = $this->schemaCall('schema', $node['children'] ?? [], $methodIndent, $level);
        $this->appendChrome($node, $lines, $methodIndent);

        return implode("\n", $lines);
    }

    protected function renderTabs(array $node, string $class, string $indent, string $methodIndent, int $level): string
    {
        $lines = ["{$indent}{$class}::make(" . $this->phpString($node['title'] ?? 'Tabs') . ")"];
        $lines[] = $this->schemaCall('tabs', $this->onlyTypes($node['children'] ?? [], ['Tab']), $methodIndent, $level);

        if (! empty($node['persistTab'])) {
            $lines[] = "{$methodIndent}->persistTabInQueryString()";
        }

        $this->appendChrome($node, $lines, $methodIndent);

        return implode("\n", $lines);
    }

    protected function renderWizard(array $node, string $class, string $indent, string $methodIndent, int $level): string
    {
        $lines = ["{$indent}{$class}::make(["];
        $steps = $this->onlyTypes($node['children'] ?? [], ['Step']);

        if ($steps !== []) {
            $lines[] = $this->renderNodes($steps, $level + 1);
            $lines[] = "{$indent}])";
        } else {
            $lines = ["{$indent}{$class}::make([])"];
        }

        if (! empty($node['skippable'])) {
            $lines[] = "{$methodIndent}->skippable()";
        }

        $start = (int) ($node['startOnStep'] ?? 1);
        if ($start > 1) {
            $lines[] = "{$methodIndent}->startOnStep({$start})";
        }

        $this->appendChrome($node, $lines, $methodIndent);

        return implode("\n", $lines);
    }

    protected function renderCallout(array $node, string $class, string $indent, string $methodIndent): string
    {
        $lines = ["{$indent}{$class}::make(" . $this->phpString($node['title'] ?? 'Notice') . ")"];

        if (! empty($node['description'])) {
            $lines[] = "{$methodIndent}->description(" . $this->phpString($node['description']) . ")";
        }

        if (! empty($node['icon'])) {
            $lines[] = "{$methodIndent}->icon(" . $this->phpString($node['icon']) . ")";
        }

        $color = $node['color'] ?? '';
        if (in_array($color, ['info', 'success', 'warning', 'danger'], true)) {
            $lines[] = "{$methodIndent}->color(" . $this->phpString($color) . ")";
        }

        $this->appendChrome($node, $lines, $methodIndent);

        return implode("\n", $lines);
    }

    protected function renderNamedStep(array $node, string $class, string $indent, string $methodIndent, int $level): string
    {
        $lines = ["{$indent}{$class}::make(" . $this->phpString($node['title'] ?? ($node['type'] === 'Tab' ? 'Tab' : 'Step')) . ")"];

        if (! empty($node['description'])) {
            $lines[] = "{$methodIndent}->description(" . $this->phpString($node['description']) . ")";
        }

        if (! empty($node['icon'])) {
            $lines[] = "{$methodIndent}->icon(" . $this->phpString($node['icon']) . ")";
        }

        $lines[] = $this->schemaCall('schema', $node['children'] ?? [], $methodIndent, $level);
        $this->appendChrome($node, $lines, $methodIndent);

        return implode("\n", $lines);
    }

    protected function renderBlock(array $node, string $class, string $indent, string $methodIndent, int $level): string
    {
        $lines = ["{$indent}{$class}::make(" . $this->phpString($node['name'] ?? 'block') . ")"];

        if (! empty($node['label'])) {
            $lines[] = "{$methodIndent}->label(" . $this->phpString($node['label']) . ")";
        }

        if (! empty($node['icon'])) {
            $lines[] = "{$methodIndent}->icon(" . $this->phpString($node['icon']) . ")";
        }

        $lines[] = $this->schemaCall('schema', $node['children'] ?? [], $methodIndent, $level);
        $this->appendChrome($node, $lines, $methodIndent);

        return implode("\n", $lines);
    }

    protected function renderBuilder(array $node, string $class, string $indent, string $methodIndent, int $level): string
    {
        $lines = ["{$indent}{$class}::make(" . $this->phpString($node['name'] ?? 'content') . ")"];
        $this->appendIdentity($node, $lines, $methodIndent, false);
        $lines[] = $this->schemaCall('blocks', $this->onlyTypes($node['children'] ?? [], ['Block']), $methodIndent, $level);
        $this->appendRepeatLimits($node, $lines, $methodIndent);
        $this->appendState($node, $lines, $methodIndent, false);
        $this->appendChrome($node, $lines, $methodIndent);

        return implode("\n", $lines);
    }

    protected function renderRepeater(array $node, string $class, string $indent, string $methodIndent, int $level): string
    {
        $lines = ["{$indent}{$class}::make(" . $this->phpString($node['name'] ?? 'items') . ")"];
        $this->appendIdentity($node, $lines, $methodIndent, false);
        $lines[] = $this->schemaCall('schema', $node['children'] ?? [], $methodIndent, $level);

        if (! empty($node['columns']) && (int) $node['columns'] > 1) {
            $lines[] = "{$methodIndent}->columns(" . (int) $node['columns'] . ")";
        }

        $this->appendRepeatLimits($node, $lines, $methodIndent);
        $this->appendState($node, $lines, $methodIndent, false);
        $this->appendChrome($node, $lines, $methodIndent);

        return implode("\n", $lines);
    }

    protected function renderField(array $node, string $class, string $indent, string $methodIndent, int $level): string
    {
        $type = $node['type'] ?? 'TextInput';
        $lines = ["{$indent}{$class}::make(" . $this->phpString($node['name'] ?? 'field') . ")"];

        if ($type !== 'Hidden') {
            $this->appendIdentity($node, $lines, $methodIndent, true);
        }

        $this->appendFieldBehavior($node, $lines, $methodIndent, $level);
        $this->appendState($node, $lines, $methodIndent, $type !== 'Select');
        $this->appendChrome($node, $lines, $methodIndent);

        return implode("\n", $lines);
    }

    protected function appendFieldBehavior(array $node, array &$lines, string $methodIndent, int $level): void
    {
        $type = $node['type'] ?? '';

        if ($type === 'TextInput') {
            $this->appendTextInput($node, $lines, $methodIndent);
        }

        if ($type === 'Textarea' && ! empty($node['rows'])) {
            $lines[] = "{$methodIndent}->rows(" . max(1, (int) $node['rows']) . ")";
        }

        if (in_array($type, ['TextInput', 'Textarea'], true)) {
            $this->appendLengths($node, $lines, $methodIndent);
        }

        if ($type === 'TextInput') {
            if (! empty($node['prefix'])) {
                $lines[] = "{$methodIndent}->prefix(" . $this->phpString($node['prefix']) . ")";
            }
            if (! empty($node['suffix'])) {
                $lines[] = "{$methodIndent}->suffix(" . $this->phpString($node['suffix']) . ")";
            }
        }

        if (in_array($type, ['Select', 'Radio', 'CheckboxList', 'ToggleButtons'], true)) {
            $this->appendChoice($node, $lines, $methodIndent, $level);
        }

        if ($type === 'Toggle') {
            if (! empty($node['onColor'])) {
                $lines[] = "{$methodIndent}->onColor(" . $this->phpString($node['onColor']) . ")";
            }
            if (isset($node['inline']) && $node['inline'] === false) {
                $lines[] = "{$methodIndent}->inline(false)";
            }
        }

        if (in_array($type, ['Radio', 'ToggleButtons', 'CheckboxList'], true) && ! empty($node['inline'])) {
            $lines[] = "{$methodIndent}->inline()";
        }

        if ($type === 'CheckboxList' && ! empty($node['columns']) && (int) $node['columns'] > 1) {
            $lines[] = "{$methodIndent}->columns(" . (int) $node['columns'] . ")";
        }

        if (in_array($type, ['DatePicker', 'DateTimePicker', 'TimePicker'], true)) {
            if (isset($node['native']) && $node['native'] === false) {
                $lines[] = "{$methodIndent}->native(false)";
            }
            if (! empty($node['displayFormat'])) {
                $lines[] = "{$methodIndent}->displayFormat(" . $this->phpString($node['displayFormat']) . ")";
            }
        }

        if ($type === 'FileUpload') {
            $this->appendFileUpload($node, $lines, $methodIndent, $level);
        }

        if ($type === 'TagsInput') {
            if (! empty($node['separator'])) {
                $lines[] = "{$methodIndent}->separator(" . $this->phpString($node['separator']) . ")";
            }
            $suggestions = $this->splitList($node['suggestions'] ?? '');
            if ($suggestions !== []) {
                $lines[] = "{$methodIndent}->suggestions(" . $this->inlineStringList($suggestions) . ")";
            }
        }

        if ($type === 'KeyValue') {
            if (! empty($node['keyLabel'])) {
                $lines[] = "{$methodIndent}->keyLabel(" . $this->phpString($node['keyLabel']) . ")";
            }
            if (! empty($node['valueLabel'])) {
                $lines[] = "{$methodIndent}->valueLabel(" . $this->phpString($node['valueLabel']) . ")";
            }
        }

        if ($type === 'Slider') {
            $min = $node['minValue'] ?? null;
            $max = $node['maxValue'] ?? null;
            if (is_numeric($min) && is_numeric($max)) {
                $lines[] = "{$methodIndent}->range(minValue: " . $this->numeric($min) . ", maxValue: " . $this->numeric($max) . ")";
            }
            if (isset($node['step']) && is_numeric($node['step']) && (float) $node['step'] > 0) {
                $lines[] = "{$methodIndent}->step(" . $this->numeric($node['step']) . ")";
            }
        }

        if ($type === 'CodeEditor') {
            $language = strtolower((string) ($node['language'] ?? ''));
            if (isset(self::LANGUAGES[$language])) {
                $this->usesLanguage = true;
                $lines[] = "{$methodIndent}->language(Language::" . self::LANGUAGES[$language] . ")";
            }
            if (! empty($node['wrap'])) {
                $lines[] = "{$methodIndent}->wrap()";
            }
        }
    }

    protected function appendTextInput(array $node, array &$lines, string $methodIndent): void
    {
        $subType = $node['subType'] ?? 'text';

        if ($subType === 'email') {
            $lines[] = "{$methodIndent}->email()";
        } elseif ($subType === 'numeric') {
            $lines[] = "{$methodIndent}->numeric()";
            if (isset($node['minValue']) && is_numeric($node['minValue'])) {
                $lines[] = "{$methodIndent}->minValue(" . $this->numeric($node['minValue']) . ")";
            }
            if (isset($node['maxValue']) && is_numeric($node['maxValue'])) {
                $lines[] = "{$methodIndent}->maxValue(" . $this->numeric($node['maxValue']) . ")";
            }
        } elseif ($subType === 'integer') {
            $lines[] = "{$methodIndent}->integer()";
        } elseif ($subType === 'password') {
            $lines[] = "{$methodIndent}->password()";
            if (! isset($node['revealable']) || $node['revealable']) {
                $lines[] = "{$methodIndent}->revealable()";
            }
        } elseif ($subType === 'tel') {
            $lines[] = "{$methodIndent}->tel()";
        } elseif ($subType === 'url') {
            $lines[] = "{$methodIndent}->url()";
        }
    }

    protected function appendChoice(array $node, array &$lines, string $methodIndent, int $level): void
    {
        $type = $node['type'] ?? '';

        if ($type === 'Select' && ! empty($node['disabled'])) {
            $lines[] = "{$methodIndent}->disabled()";
        }

        if ($type === 'Select' && ! empty($node['multiple'])) {
            $lines[] = "{$methodIndent}->multiple()";
        }

        if ($type === 'Select' && ! empty($node['relationship'])) {
            $name = trim((string) ($node['relationshipName'] ?? ''));
            $title = trim((string) ($node['titleAttribute'] ?? 'name'));
            $args = [];
            if ($name !== '') {
                $args[] = 'name: ' . $this->phpString($name);
            }
            if ($title !== '') {
                $args[] = 'titleAttribute: ' . $this->phpString($title);
            }
            $lines[] = "{$methodIndent}->relationship(" . implode(', ', $args) . ")";
        } else {
            $options = $node['options'] ?? [];
            if (is_array($options) && $options !== []) {
                $optionIndent = str_repeat($this->indentUnit, $level + 2);
                $optionLines = [];
                foreach ($options as $option) {
                    if (! is_array($option)) {
                        continue;
                    }
                    $optionLines[] = "{$optionIndent}" . var_export((string) ($option['value'] ?? ''), true)
                        . ' => ' . var_export((string) ($option['label'] ?? ''), true);
                }
                if ($optionLines !== []) {
                    $lines[] = "{$methodIndent}->options([\n" . implode(",\n", $optionLines) . ",\n{$methodIndent}])";
                }
            }
        }

        if (! empty($node['searchable'])) {
            $columns = $type === 'Select' ? $this->splitList($node['searchColumns'] ?? '') : [];
            if ($columns !== []) {
                $lines[] = "{$methodIndent}->searchable(" . $this->inlineStringList($columns) . ")";
            } else {
                $lines[] = "{$methodIndent}->searchable()";
            }
        }

        if ($type === 'Select' && ! empty($node['preload'])) {
            $lines[] = "{$methodIndent}->preload()";
        }

        if ($type === 'Select' && isset($node['native']) && $node['native'] === false) {
            $lines[] = "{$methodIndent}->native(false)";
        }
    }

    protected function appendFileUpload(array $node, array &$lines, string $methodIndent, int $level): void
    {
        if (! empty($node['image'])) {
            $lines[] = "{$methodIndent}->image()";
        }

        if (! empty($node['multiple'])) {
            $lines[] = "{$methodIndent}->multiple()";
        }

        if (! empty($node['disk'])) {
            $lines[] = "{$methodIndent}->disk(" . $this->phpString($node['disk']) . ")";
        }

        if (! empty($node['directory'])) {
            $lines[] = "{$methodIndent}->directory(" . $this->phpString($node['directory']) . ")";
        }

        $accepted = $this->splitList($node['acceptedFileTypes'] ?? '');
        if ($accepted !== []) {
            $lines[] = "{$methodIndent}->acceptedFileTypes(" . $this->inlineStringList($accepted) . ")";
        }

        if (isset($node['maxSize']) && is_numeric($node['maxSize']) && (int) $node['maxSize'] > 0) {
            $lines[] = "{$methodIndent}->maxSize(" . (int) $node['maxSize'] . ")";
        }
    }

    protected function appendIdentity(array $node, array &$lines, string $methodIndent, bool $includePlaceholder): void
    {
        if (! empty($node['label'])) {
            $lines[] = "{$methodIndent}->label(" . $this->phpString($node['label']) . ")";
        }

        if ($includePlaceholder && ! empty($node['placeholder'])) {
            $lines[] = "{$methodIndent}->placeholder(" . $this->phpString($node['placeholder']) . ")";
        }

        if (! empty($node['helperText'])) {
            $lines[] = "{$methodIndent}->helperText(" . $this->phpString($node['helperText']) . ")";
        }
    }

    protected function appendLengths(array $node, array &$lines, string $methodIndent): void
    {
        if (isset($node['minLength']) && is_numeric($node['minLength']) && (int) $node['minLength'] > 0) {
            $lines[] = "{$methodIndent}->minLength(" . (int) $node['minLength'] . ")";
        }

        if (isset($node['maxLength']) && is_numeric($node['maxLength']) && (int) $node['maxLength'] > 0) {
            $lines[] = "{$methodIndent}->maxLength(" . (int) $node['maxLength'] . ")";
        }
    }

    protected function appendRepeatLimits(array $node, array &$lines, string $methodIndent): void
    {
        if (! empty($node['addActionLabel'])) {
            $lines[] = "{$methodIndent}->addActionLabel(" . $this->phpString($node['addActionLabel']) . ")";
        }

        if (isset($node['reorderable']) && $node['reorderable'] === false) {
            $lines[] = "{$methodIndent}->reorderable(false)";
        }

        if (! empty($node['collapsible'])) {
            $lines[] = "{$methodIndent}->collapsible()";
        }

        if (isset($node['minItems']) && is_numeric($node['minItems']) && (int) $node['minItems'] > 0) {
            $lines[] = "{$methodIndent}->minItems(" . (int) $node['minItems'] . ")";
        }

        if (isset($node['maxItems']) && is_numeric($node['maxItems']) && (int) $node['maxItems'] > 0) {
            $lines[] = "{$methodIndent}->maxItems(" . (int) $node['maxItems'] . ")";
        }
    }

    protected function appendRelationship(array $node, array &$lines, string $methodIndent): void
    {
        $name = trim((string) ($node['relationship'] ?? ''));
        if ($name === '') {
            return;
        }

        $lines[] = "{$methodIndent}->relationship(" . $this->phpString($name) . ")";
    }

    protected function appendState(array $node, array &$lines, string $methodIndent, bool $includeDisabled): void
    {
        if (! empty($node['required'])) {
            $lines[] = "{$methodIndent}->required()";
        }

        if ($includeDisabled && ! empty($node['disabled'])) {
            $lines[] = "{$methodIndent}->disabled()";
        }

        if (! empty($node['readOnly'])) {
            $lines[] = "{$methodIndent}->readOnly()";
        }

        $default = $this->exportDefault($node);
        if ($default !== null) {
            $lines[] = "{$methodIndent}->default({$default})";
        }

        if (! empty($node['live'])) {
            $lines[] = "{$methodIndent}->live()";
        }
    }

    protected function appendChrome(array $node, array &$lines, string $methodIndent): void
    {
        if (isset($node['columnSpan'])) {
            if ($node['columnSpan'] === 'full') {
                $lines[] = "{$methodIndent}->columnSpanFull()";
            } elseif (is_numeric($node['columnSpan']) && (int) $node['columnSpan'] > 1) {
                $lines[] = "{$methodIndent}->columnSpan(" . (int) $node['columnSpan'] . ")";
            }
        }

        if (isset($node['grow']) && $node['grow'] === false) {
            $lines[] = "{$methodIndent}->grow(false)";
        }

        $rule = $node['visibleWhen'] ?? null;
        $hasRule = is_array($rule) && ! empty($rule['enabled']) && trim((string) ($rule['field'] ?? '')) !== '';

        if (! empty($node['hidden']) && ! $hasRule) {
            $lines[] = "{$methodIndent}->hidden()";
        }

        if ($hasRule) {
            $this->usesGet = true;
            $lines[] = "{$methodIndent}->visible(fn (Get \$get): bool => " . $this->visibilityExpression($rule) . ")";
        }

        $visibleOn = self::OPERATIONS[strtolower((string) ($node['visibleOn'] ?? ''))] ?? null;
        if ($visibleOn !== null) {
            $this->usesOperation = true;
            $lines[] = "{$methodIndent}->visibleOn(Operation::{$visibleOn})";
        }

        $hiddenOn = self::OPERATIONS[strtolower((string) ($node['hiddenOn'] ?? ''))] ?? null;
        if ($hiddenOn !== null) {
            $this->usesOperation = true;
            $lines[] = "{$methodIndent}->hiddenOn(Operation::{$hiddenOn})";
        }
    }

    protected function visibilityExpression(array $rule): string
    {
        $field = var_export((string) $rule['field'], true);
        $get = "\$get({$field})";
        $operator = $rule['operator'] ?? 'equals';

        return match ($operator) {
            'not_equals' => "{$get} !== " . var_export((string) ($rule['value'] ?? ''), true),
            'filled' => "filled({$get})",
            'blank' => "blank({$get})",
            'truthy' => "(bool) {$get}",
            default => "{$get} === " . var_export((string) ($rule['value'] ?? ''), true),
        };
    }

    protected function schemaCall(string $method, array $children, string $methodIndent, int $level): string
    {
        if ($children === []) {
            return "{$methodIndent}->{$method}([])";
        }

        $body = $this->renderNodes($children, $level + 2);

        return "{$methodIndent}->{$method}([\n{$body},\n{$methodIndent}])";
    }

    protected function exportDefault(array $node): ?string
    {
        if (! array_key_exists('default', $node) || $node['default'] === '' || $node['default'] === null) {
            return null;
        }

        $value = $node['default'];
        $type = $node['type'] ?? '';

        if (in_array($type, ['Toggle', 'Checkbox'], true)) {
            $normalized = strtolower((string) $value);
            if (in_array($normalized, ['1', '0', 'true', 'false'], true)) {
                return filter_var($value, FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false';
            }
        }

        if ($type === 'Slider' && is_numeric($value)) {
            return $this->numeric($value);
        }

        if ($type === 'TextInput' && ($node['subType'] ?? '') === 'numeric' && is_numeric($value)) {
            return $this->numeric($value);
        }

        return var_export((string) $value, true);
    }

    /**
     * @param  array<int, mixed>  $nodes
     * @param  array<int, string>  $types
     * @return array<int, array<string, mixed>>
     */
    protected function onlyTypes(array $nodes, array $types): array
    {
        return array_values(array_filter($nodes, function ($node) use ($types) {
            return is_array($node) && in_array($node['type'] ?? '', $types, true);
        }));
    }

    /**
     * @return array<int, string>
     */
    protected function splitList(mixed $value): array
    {
        if (is_array($value)) {
            $parts = $value;
        } else {
            $parts = preg_split('/\s*,\s*/', (string) $value) ?: [];
        }

        $clean = [];
        foreach ($parts as $part) {
            $part = trim((string) $part);
            if ($part !== '') {
                $clean[] = $part;
            }
        }

        return $clean;
    }

    /**
     * @param  array<int, string>  $values
     */
    protected function inlineStringList(array $values): string
    {
        $exported = array_map(fn (string $value) => var_export($value, true), $values);

        return '[' . implode(', ', $exported) . ']';
    }

    protected function numeric(mixed $value): string
    {
        $number = 0 + $value;

        if ((float) (int) $number === (float) $number) {
            return (string) (int) $number;
        }

        return (string) $number;
    }

    protected function phpString(mixed $value): string
    {
        return var_export((string) $value, true);
    }

    protected function className(string $type): string
    {
        $fqcn = self::COMPONENTS[$type] ?? 'Filament\\Forms\\Components\\' . $type;

        if ($this->importStyle === 'fqcn') {
            return '\\' . $fqcn;
        }

        $parts = explode('\\', $fqcn);

        return (string) end($parts);
    }

    protected function renderImports(array $nodes, bool $insideClass = false): string
    {
        if ($this->importStyle === 'fqcn') {
            return '';
        }

        $imports = [];
        $this->collectImports($nodes, $imports);

        if ($this->usesGet) {
            $imports[] = 'use Filament\\Schemas\\Components\\Utilities\\Get;';
        }

        if ($this->usesOperation) {
            $imports[] = 'use Filament\\Support\\Enums\\Operation;';
        }

        if ($this->usesLanguage) {
            $imports[] = 'use Filament\\Forms\\Components\\CodeEditor\\Enums\\Language;';
        }

        $imports = array_values(array_unique($imports));
        sort($imports);

        return implode("\n", $imports);
    }

    protected function collectImports(array $nodes, array &$imports): void
    {
        foreach ($nodes as $node) {
            if (! is_array($node)) {
                continue;
            }

            $type = $node['type'] ?? 'TextInput';
            $fqcn = self::COMPONENTS[$type] ?? null;
            if ($fqcn !== null) {
                $imports[] = 'use ' . $fqcn . ';';
            }

            if (! empty($node['children']) && is_array($node['children'])) {
                $this->collectImports($node['children'], $imports);
            }
        }
    }
}
