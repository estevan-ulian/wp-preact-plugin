<?php

if (! defined('ABSPATH')) die('No direct access allowed');

if (! class_exists('WPPreactPluginShortcode')) {

  class WPPreactPluginShortcode
  {
    protected static $instance = null;

    public function __construct()
    {
      add_action('wp_enqueue_scripts', array($this, 'register_frontend_scripts'), 5);
      add_shortcode('wp_preact_plugin', array($this, 'shortcode_callback'), 10);
    }

    /**
     * Shortcode callback function     
     * @param array $atts Shortcode attributes
     * @return string HTML output of the shortcode
     */
    public function shortcode_callback($atts)
    {
      // Enqueue registered scripts and styles only when shortcode is used
      wp_enqueue_style('wp-preact-plugin-css');
      wp_enqueue_script('wp-preact-plugin-js');

      // Pass data and strings to frontend via wp_localize_script
      wp_localize_script(
        'wp-preact-plugin-js',
        'wp_preact_plugin_args',
        array(
          'root' => 'wp_preact_plugin_root',
          'assets_url' => WPPreactPlugin::get_asset_url(''),
          'strings' => array(
            'example' => 'This is a example value from pHp',
            'start_counter' => 123,
          ),
        )
      );

      ob_start();
?>
      <div id="wp_preact_plugin_root">
        <!-- Preact app will be mounted here -->
      </div>
<?php
      return ob_get_clean();
    }

    /**
     * Register frontend scripts and styles     
     * @return void
     */
    public function register_frontend_scripts()
    {
      wp_register_style(
        'wp-preact-plugin-css',
        WPPreactPlugin::get_asset_url('css/wp-preact-plugin.css'),
        array(),
        WP_REACT_VERSION
      );

      wp_register_script(
        'wp-preact-plugin-js',
        WPPreactPlugin::get_asset_url('js/wp-preact-plugin.js'),
        array(),
        WP_REACT_VERSION,
        true
      );
    }

    public static function get_instance()
    {
      if (self::$instance === null) {
        self::$instance = new self();
      }
      return self::$instance;
    }
  }

  WPPreactPluginShortcode::get_instance();
}
