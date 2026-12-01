<?php

// Use classic editing for posts and widgets without changing saved content.
add_filter('use_block_editor_for_post_type', '__return_false');
add_filter('use_widgets_block_editor', '__return_false');

// Disable the Customizer and Theme File Editor without blocking theme management.
add_filter('map_meta_cap', function ($caps, $cap) {
    return in_array($cap, ['customize', 'edit_themes'], true) ? ['do_not_allow'] : $caps;
}, 10, 2);

// Remove editor, pattern, and font-library links from the admin and toolbar.
add_action('admin_menu', function () {
    remove_submenu_page('themes.php', 'site-editor.php');
    remove_submenu_page('themes.php', 'site-editor.php?p=/pattern');
    remove_submenu_page('themes.php', 'edit.php?post_type=wp_block');
    remove_submenu_page('themes.php', 'font-library.php');
    remove_submenu_page('themes.php', 'theme-editor.php');
    remove_submenu_page('tools.php', 'theme-editor.php');
}, 999);

add_action('admin_bar_menu', function ($admin_bar) {
    $admin_bar->remove_node('site-editor');
    $admin_bar->remove_node('customize');
}, 999);

// Block direct access to the Site Editor, Font Library, and pattern screens.
add_action('admin_init', function () {
    global $pagenow;

    $post_type = isset($_REQUEST['post_type']) && is_string($_REQUEST['post_type'])
        ? sanitize_key(wp_unslash($_REQUEST['post_type']))
        : '';
    $taxonomy = isset($_REQUEST['taxonomy']) && is_string($_REQUEST['taxonomy'])
        ? sanitize_key(wp_unslash($_REQUEST['taxonomy']))
        : '';
    $post_id = isset($_REQUEST['post']) && is_scalar($_REQUEST['post']) ? absint($_REQUEST['post']) : 0;

    if (in_array($pagenow, ['site-editor.php', 'font-library.php'], true)
        || (in_array($pagenow, ['edit.php', 'post-new.php'], true) && $post_type === 'wp_block')
        || ($pagenow === 'post.php' && $post_id && get_post_type($post_id) === 'wp_block')
        || (in_array($pagenow, ['edit-tags.php', 'term.php'], true) && $taxonomy === 'wp_pattern_category')) {
        wp_die('This administration screen is disabled.', '', ['response' => 403]);
    }
});
