<?php
/*
Plugin Name: Dynamic Menu Product Categories
Description: A special plugin that adds product categories to the automatically selected list.
Plugin URI: https://pal-code.com
Version: 1.0
Author: Pal Code
Author URI: https://pal-code.com
License: GPL v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: dynamic-menu-product-categories
Domain Path: /languages
*/

if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('DMPC_MIN_PHP_VERSION', '7.4');
define('DMPC_MIN_WP_VERSION', '5.8');
define('DMPC_MIN_WC_VERSION', '6.0');
define('DMPC_PLUGIN_VERSION', '1.1');

// Check PHP Version
if (version_compare(PHP_VERSION, DMPC_MIN_PHP_VERSION, '<')) {
    function dmpc_php_version_notice() {
        ?>
        <div class="error notice">
            <p><?php printf(esc_html__('Dynamic Menu Product Categories requires PHP version %s or higher. Your current PHP version is %s. Please upgrade your PHP version.', 'dynamic-menu-product-categories'), DMPC_MIN_PHP_VERSION, PHP_VERSION); ?></p>
        </div>
        <?php
    }
    add_action('admin_notices', 'dmpc_php_version_notice');
    return;
}

// Check WordPress Version
if (version_compare($GLOBALS['wp_version'], DMPC_MIN_WP_VERSION, '<')) {
    function dmpc_wp_version_notice() {
        ?>
        <div class="error notice">
            <p><?php printf(esc_html__('Dynamic Menu Product Categories requires WordPress version %s or higher. Please upgrade WordPress.', 'dynamic-menu-product-categories'), DMPC_MIN_WP_VERSION); ?></p>
        </div>
        <?php
    }
    add_action('admin_notices', 'dmpc_wp_version_notice');
    return;
}

function dmpc_load_textdomain() {
    load_plugin_textdomain('dynamic-menu-product-categories', false, dirname(plugin_basename(__FILE__)) . '/languages');
}
add_action('plugins_loaded', 'dmpc_load_textdomain');


function dmpc_check_if_woocommerce_is_active() {
    if (!class_exists('WooCommerce')) {
        deactivate_plugins(plugin_basename(__FILE__));
        add_action('admin_notices', 'dmpc_woocommerce_required_notice');
        return;
    }

    // Check WooCommerce version
    if (version_compare(WC_VERSION, DMPC_MIN_WC_VERSION, '<')) {
        deactivate_plugins(plugin_basename(__FILE__));
        add_action('admin_notices', 'dmpc_woocommerce_version_notice');
        return;
    }
}
add_action('admin_init', 'dmpc_check_if_woocommerce_is_active');


function dmpc_woocommerce_required_notice() {
    ?>
    <div class="error notice">
        <p><?php esc_html_e('The "Dynamic Menu Product Categories" plugin requires WooCommerce to be installed and activated.', 'dynamic-menu-product-categories'); ?></p>
    </div>
    <?php
}

function dmpc_woocommerce_version_notice() {
    ?>
    <div class="error notice">
        <p><?php printf(esc_html__('Dynamic Menu Product Categories requires WooCommerce version %s or higher. Please upgrade WooCommerce.', 'dynamic-menu-product-categories'), DMPC_MIN_WC_VERSION); ?></p>
    </div>
    <?php
}


require_once plugin_dir_path(__FILE__) . 'includes/class-dmpc-dynamic-menu-product-categories.php';


function dmpc_enqueue_styles() {
    wp_enqueue_style('dmpc-styles', plugin_dir_url(__FILE__) . 'assets/css/styles.css', array(), DMPC_PLUGIN_VERSION, 'all');
}
add_action('admin_enqueue_scripts', 'dmpc_enqueue_styles');


function dmpc_run_dynamic_menu_product_categories() {
    $plugin = new Dmpc_Dynamic_Menu_Product_Categories();
    $plugin->run();
}
dmpc_run_dynamic_menu_product_categories();
