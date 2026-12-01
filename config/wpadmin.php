<?php

// Use classic editing for posts and widgets without changing saved content.
add_filter('use_block_editor_for_post_type', '__return_false');
add_filter('use_widgets_block_editor', '__return_false');

// Disable the Customizer without removing other theme management capabilities.
add_filter('map_meta_cap', function ($caps, $cap) {
    return $cap === 'customize' ? ['do_not_allow'] : $caps;
}, 10, 2);

// Remove Site Editor and Patterns links from the admin and toolbar.
add_action('admin_menu', function () {
    remove_submenu_page('themes.php', 'site-editor.php');
    remove_submenu_page('themes.php', 'site-editor.php?p=/pattern');
    remove_submenu_page('themes.php', 'edit.php?post_type=wp_block');
}, 999);

add_action('admin_bar_menu', function ($admin_bar) {
    $admin_bar->remove_node('site-editor');
    $admin_bar->remove_node('customize');
}, 999);

// Block direct access to the Site Editor and pattern administration screens.
add_action('admin_init', function () {
    global $pagenow;

    $post_type = isset($_REQUEST['post_type']) && is_string($_REQUEST['post_type'])
        ? sanitize_key(wp_unslash($_REQUEST['post_type']))
        : '';
    $taxonomy = isset($_REQUEST['taxonomy']) && is_string($_REQUEST['taxonomy'])
        ? sanitize_key(wp_unslash($_REQUEST['taxonomy']))
        : '';
    $post_id = isset($_REQUEST['post']) && is_scalar($_REQUEST['post']) ? absint($_REQUEST['post']) : 0;

    if ($pagenow === 'site-editor.php'
        || (in_array($pagenow, ['edit.php', 'post-new.php'], true) && $post_type === 'wp_block')
        || ($pagenow === 'post.php' && $post_id && get_post_type($post_id) === 'wp_block')
        || (in_array($pagenow, ['edit-tags.php', 'term.php'], true) && $taxonomy === 'wp_pattern_category')) {
        wp_die('The Site Editor and pattern administration are disabled.', '', ['response' => 403]);
    }
});
