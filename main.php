<?php

/**
 * Plugin Name:  Wordpress Preact Plugin
 * Description:  A WordPress plugin with Preact frontend integration using Vite. Use the shortcode <code>[wp_preact_plugin]</code> to display the Preact app.
 * Version:      1.0.0
 * Author:       Estevan Ulian
 * Author URI:   https://github.com/estevan-ulian
 * Text Domain:  wp-preact-plugin
 * Domain Path:  /languages/
 * Requires PHP: 7.4
 * Plugin URI:   https://github.com/estevan-ulian/wp-preact-plugin
 */


if (! defined('ABSPATH')) exit;

define('WP_REACT_VERSION', '1.0.0');

if (!class_exists(('WPPreactPlugin'))) {

    class WPPreactPlugin
    {
        protected static $instance = null;
        protected static $_assets_dir = 'assets';
        const DIR = __DIR__;
        const FILE = __FILE__;

        public function __construct()
        {
            require_once plugin_dir_path(self::FILE) . 'includes/shortcodes/wp-preact-shortcode.php';
        }

        public static function get_asset_url($file_path)
        {
            return plugins_url(self::$_assets_dir . '/' . $file_path, self::FILE);
        }

        public static function get_instance()
        {
            if (self::$instance === null) {
                self::$instance = new self();
            }
            return self::$instance;
        }
    }

    WPPreactPlugin::get_instance();
}
