<?php

add_filter('enter_title_here', function ($placeholder, $post) {
    return $post->post_type === 'd11z_faq' ? 'Enter question (title)' : $placeholder;
}, 10, 2);