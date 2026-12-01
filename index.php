<?php
/**
 * Plugin Name: d11zcore
 * Description: Core plugin containing custom functionality for projects developed or customized by d11z.
 * Version: 0.1.0
 * Author: d11z
 */

// Load admin settings, ACF integration, and feature modules.
require_once plugin_dir_path(__FILE__) . 'config/wpadmin.php';

require_once plugin_dir_path(__FILE__) . 'config/acfpro.php';

require_once plugin_dir_path(__FILE__) . 'modules/faqs/config.php';
