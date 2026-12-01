<?php

// Use the plugin's ACF JSON directory for its definitions.
function d11zcore_acf_json_path($path)
{
    return dirname(__DIR__) . '/acf-json';
}

// Route these ACF definitions to the plugin's JSON directory when saved.
$acf_items = [
    'fields' => [
        'group_6b0e5e8be4a83', // Core Options Fields
    ],
    'post_types' => [
        'post_type_6b0e6750a955b', // FAQs
    ],
    'options_pages' => [
        'ui_options_page_6b0e5d4b76cc2', // Core Options
    ],
    'taxonomies' => [],
];

foreach (array_merge(...array_values($acf_items)) as $key) {
    add_filter("acf/settings/save_json/key={$key}", 'd11zcore_acf_json_path');
}

// Temporarily enable this catchall to save all ACF definitions in the plugin.
// add_filter('acf/settings/save_json', 'd11zcore_acf_json_path');

// Load plugin definitions alongside ACF's other JSON paths.
add_filter('acf/settings/load_json', function ($paths) {
    $paths[] = d11zcore_acf_json_path('');
    return $paths;
});
