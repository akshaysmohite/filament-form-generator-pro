<?php

use Akshay\FilamentFormGeneratorPro\Services\CodeGenerator;

class CodeGeneratorTest
{
    public function runAllTests(): void
    {
        $this->testEmptySchema();
        $this->testTextInputImportsAndModifiers();
        $this->testSectionUsesSchemaNamespace();
        $this->testTabsWizardAndRepeater();
        $this->testBuilderBlock();
        $this->testRelationshipSelect();
        $this->testFileUploadAndSlider();
        $this->testVisibilityAndOperation();
        $this->testWrappedSchemaMethod();
        $this->testFqcnUsesLeadingSlash();
        $this->testLayoutRelationshipAndCodeEditor();

        echo "All CodeGenerator tests passed.\n";
    }

    public function testEmptySchema(): void
    {
        $code = (new CodeGenerator())->generate([]);
        assert(str_contains($code, 'No components added yet'), 'Empty canvas should explain itself');
    }

    public function testTextInputImportsAndModifiers(): void
    {
        $code = (new CodeGenerator())->generate([
            [
                'type' => 'TextInput',
                'name' => 'email',
                'label' => 'Email address',
                'subType' => 'email',
                'required' => true,
                'columnSpan' => 'full',
            ],
        ]);

        assert(str_contains($code, 'use Filament\\Forms\\Components\\TextInput;'), 'Text input import');
        assert(str_contains($code, "TextInput::make('email')"), 'Field name');
        assert(str_contains($code, "->label('Email address')"), 'Label');
        assert(str_contains($code, '->email()'), 'Email subtype');
        assert(str_contains($code, '->required()'), 'Required');
        assert(str_contains($code, '->columnSpanFull()'), 'Full span');
    }

    public function testSectionUsesSchemaNamespace(): void
    {
        $code = (new CodeGenerator())->generate([
            [
                'type' => 'Section',
                'title' => 'User details',
                'description' => 'Account info',
                'columns' => 2,
                'collapsible' => true,
                'children' => [
                    ['type' => 'TextInput', 'name' => 'username', 'required' => true],
                ],
            ],
        ]);

        assert(str_contains($code, 'use Filament\\Schemas\\Components\\Section;'), 'Section lives in schemas');
        assert(str_contains($code, "Section::make('User details')"), 'Section heading');
        assert(str_contains($code, "->description('Account info')"), 'Description');
        assert(str_contains($code, '->columns(2)'), 'Columns');
        assert(str_contains($code, '->collapsible()'), 'Collapsible');
        assert(str_contains($code, "TextInput::make('username')"), 'Nested field');
    }

    public function testTabsWizardAndRepeater(): void
    {
        $code = (new CodeGenerator())->generate([
            [
                'type' => 'Tabs',
                'title' => 'Profile',
                'children' => [
                    [
                        'type' => 'Tab',
                        'title' => 'Account',
                        'children' => [
                            ['type' => 'TextInput', 'name' => 'name'],
                        ],
                    ],
                ],
            ],
            [
                'type' => 'Wizard',
                'skippable' => true,
                'children' => [
                    ['type' => 'Step', 'title' => 'Order', 'children' => []],
                ],
            ],
            [
                'type' => 'Repeater',
                'name' => 'members',
                'label' => 'Members',
                'addActionLabel' => 'Add member',
                'minItems' => 1,
                'children' => [
                    ['type' => 'TextInput', 'name' => 'role'],
                ],
            ],
        ]);

        assert(str_contains($code, 'use Filament\\Schemas\\Components\\Tabs;'), 'Tabs import');
        assert(str_contains($code, 'use Filament\\Schemas\\Components\\Tabs\\Tab;'), 'Tab import');
        assert(str_contains($code, 'use Filament\\Schemas\\Components\\Wizard;'), 'Wizard import');
        assert(str_contains($code, 'use Filament\\Schemas\\Components\\Wizard\\Step;'), 'Step import');
        assert(str_contains($code, "Tabs::make('Profile')"), 'Tabs heading');
        assert(str_contains($code, '->tabs(['), 'Tabs children');
        assert(str_contains($code, "Tab::make('Account')"), 'Tab heading');
        assert(str_contains($code, '->skippable()'), 'Skippable wizard');
        assert(str_contains($code, "Step::make('Order')"), 'Wizard step');
        assert(str_contains($code, "Repeater::make('members')"), 'Repeater');
        assert(str_contains($code, "->addActionLabel('Add member')"), 'Repeater action');
        assert(str_contains($code, '->minItems(1)'), 'Repeater minimum');
    }

    public function testBuilderBlock(): void
    {
        $code = (new CodeGenerator())->generate([
            [
                'type' => 'Builder',
                'name' => 'content',
                'children' => [
                    [
                        'type' => 'Block',
                        'name' => 'heading',
                        'label' => 'Heading',
                        'children' => [
                            ['type' => 'TextInput', 'name' => 'content', 'required' => true],
                        ],
                    ],
                ],
            ],
        ]);

        assert(str_contains($code, 'use Filament\\Forms\\Components\\Builder;'), 'Builder import');
        assert(str_contains($code, 'use Filament\\Forms\\Components\\Builder\\Block;'), 'Block import');
        assert(str_contains($code, "Builder::make('content')"), 'Builder name');
        assert(str_contains($code, '->blocks(['), 'Blocks method');
        assert(str_contains($code, "Block::make('heading')"), 'Block name');
        assert(str_contains($code, "->label('Heading')"), 'Block label');
    }

    public function testRelationshipSelect(): void
    {
        $code = (new CodeGenerator())->generate([
            [
                'type' => 'Select',
                'name' => 'author_id',
                'relationship' => true,
                'relationshipName' => 'author',
                'titleAttribute' => 'name',
                'searchable' => true,
                'preload' => true,
                'disabled' => true,
                'options' => [
                    ['value' => 'ignored', 'label' => 'Ignored'],
                ],
            ],
        ]);

        $disabledAt = strpos($code, '->disabled()');
        $relationshipAt = strpos($code, '->relationship(');
        assert($disabledAt !== false && $relationshipAt !== false && $disabledAt < $relationshipAt, 'disabled() must come before relationship()');
        assert(str_contains($code, "->relationship(name: 'author', titleAttribute: 'name')"), 'Named relationship arguments');
        assert(str_contains($code, '->searchable()'), 'Searchable relationship');
        assert(str_contains($code, '->preload()'), 'Preload');
        assert(! str_contains($code, 'Ignored'), 'Static options are omitted for a relationship select');
    }

    public function testFileUploadAndSlider(): void
    {
        $code = (new CodeGenerator())->generate([
            [
                'type' => 'FileUpload',
                'name' => 'avatar',
                'image' => true,
                'directory' => 'avatars',
                'acceptedFileTypes' => 'image/png, image/jpeg',
                'maxSize' => 2048,
            ],
            [
                'type' => 'Slider',
                'name' => 'score',
                'minValue' => 0,
                'maxValue' => 10,
                'step' => 1,
            ],
        ]);

        assert(str_contains($code, "FileUpload::make('avatar')"), 'File upload');
        assert(str_contains($code, '->image()'), 'Image constraint');
        assert(str_contains($code, "->directory('avatars')"), 'Directory');
        assert(str_contains($code, "->acceptedFileTypes(['image/png', 'image/jpeg'])"), 'MIME list');
        assert(str_contains($code, '->maxSize(2048)'), 'Max size');
        assert(str_contains($code, '->range(minValue: 0, maxValue: 10)'), 'Slider range');
        assert(str_contains($code, '->step(1)'), 'Slider step');
    }

    public function testVisibilityAndOperation(): void
    {
        $code = (new CodeGenerator())->generate([
            [
                'type' => 'TextInput',
                'name' => 'company_name',
                'visibleWhen' => [
                    'enabled' => true,
                    'field' => 'is_company',
                    'operator' => 'truthy',
                ],
                'hiddenOn' => 'view',
            ],
        ]);

        assert(str_contains($code, 'use Filament\\Schemas\\Components\\Utilities\\Get;'), 'Get import');
        assert(str_contains($code, 'use Filament\\Support\\Enums\\Operation;'), 'Operation import');
        assert(str_contains($code, "->visible(fn (Get \$get): bool => (bool) \$get('is_company'))"), 'Visibility closure');
        assert(str_contains($code, '->hiddenOn(Operation::View)'), 'Hidden on view');
    }

    public function testWrappedSchemaMethod(): void
    {
        $code = (new CodeGenerator())->generate([
            ['type' => 'Toggle', 'name' => 'is_admin', 'default' => 'true'],
        ], true);

        assert(str_contains($code, 'use Filament\\Schemas\\Schema;'), 'Schema import');
        assert(str_contains($code, 'public static function form(Schema $schema): Schema'), 'Filament 5 signature');
        assert(str_contains($code, 'return $schema'), 'Returns the schema');
        assert(str_contains($code, '->components(['), 'components() replaces schema() on the form');
        assert(str_contains($code, "Toggle::make('is_admin')"), 'Toggle field');
        assert(str_contains($code, '->default(true)'), 'Boolean default');
        assert(! str_contains($code, 'Forms\\Form'), 'v3 Form class is not used');
    }

    public function testFqcnUsesLeadingSlash(): void
    {
        $code = (new CodeGenerator('fqcn'))->generate([
            [
                'type' => 'Grid',
                'columns' => 2,
                'children' => [
                    ['type' => 'DatePicker', 'name' => 'published_at', 'native' => false],
                ],
            ],
        ]);

        assert(str_contains($code, '\\Filament\\Schemas\\Components\\Grid::make(2)'), 'Grid FQCN');
        assert(str_contains($code, "\\Filament\\Forms\\Components\\DatePicker::make('published_at')"), 'Date picker FQCN');
        assert(str_contains($code, '->native(false)'), 'Native disabled');
        assert(! str_contains($code, 'use Filament'), 'FQCN output has no imports');
    }

    public function testLayoutRelationshipAndCodeEditor(): void
    {
        $code = (new CodeGenerator())->generate([
            [
                'type' => 'Fieldset',
                'label' => 'Metadata',
                'relationship' => 'metadata',
                'children' => [
                    [
                        'type' => 'CodeEditor',
                        'name' => 'snippet',
                        'language' => 'php',
                        'wrap' => true,
                    ],
                ],
            ],
            [
                'type' => 'Flex',
                'from' => 'md',
                'children' => [
                    ['type' => 'Checkbox', 'name' => 'accepted', 'grow' => false],
                ],
            ],
        ]);

        assert(str_contains($code, "Fieldset::make('Metadata')"), 'Fieldset');
        assert(str_contains($code, "->relationship('metadata')"), 'Layout relationship');
        assert(str_contains($code, 'use Filament\\Forms\\Components\\CodeEditor\\Enums\\Language;'), 'Language enum import');
        assert(str_contains($code, '->language(Language::Php)'), 'PHP language');
        assert(str_contains($code, '->wrap()'), 'Code wrap');
        assert(str_contains($code, "->from('md')"), 'Flex breakpoint');
        assert(str_contains($code, '->grow(false)'), 'Flex child does not grow');
    }
}

if (PHP_SAPI === 'cli' && basename(__FILE__) === basename($_SERVER['PHP_SELF'] ?? '')) {
    require_once __DIR__ . '/../src/Services/CodeGenerator.php';
    (new CodeGeneratorTest())->runAllTests();
}
