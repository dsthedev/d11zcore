<?php

// Use the classic editor for the selected post types.
add_filter('use_block_editor_for_post_type', function ($enabled, $post_type) {
    $classic_post_types = ['post', 'page', 'd11z_faq'];

    return in_array($post_type, $classic_post_types, true) ? false : $enabled;
}, 10, 2);
