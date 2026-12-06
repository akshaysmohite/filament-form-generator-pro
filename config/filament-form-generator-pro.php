<?php

return [
    'navigation' => [
        'group' => 'Development',
        'icon' => 'heroicon-o-sparkles',
        'sort' => 98,
        'label' => 'Form Generator Pro',
    ],

    /*
    | The builder is a developer tool. It is available in local and testing
    | unless you pass ['*'] or authorize() on the plugin.
    */
    'allowed_environments' => [
        'local',
        'testing',
    ],

    'code_generation' => [
        'import_style' => 'imported',
        'indent_spaces' => 4,
    ],
];
