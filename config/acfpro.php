<?php

function d11zcore_acf_json_path($path)
{
    return dirname(__DIR__) . '/acf-json';
}

add_filter('acf/settings/save_json/key=group_6b0e5e8be4a83', 'd11zcore_acf_json_path');
add_filter('acf/settings/save_json/key=ui_options_page_6b0e5d4b76cc2', 'd11zcore_acf_json_path');

add_filter('acf/settings/load_json', function ($paths) {
    $paths[] = d11zcore_acf_json_path('');
    return $paths;
});
