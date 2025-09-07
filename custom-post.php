<?php

/**
 * Plugin Name: Custom Post 
 * Description: Short description of the plugin
 * Version: 1.0.0
 * Author: bPlugins
 * Author URI: https://bplugins.com
 * License: GPLv3
 * License URI: https://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain: custom-post
 */

// ABS PATH
if (!defined('ABSPATH')) {
	exit;
}

// Constant
define('RACP_VERSION', isset($_SERVER['HTTP_HOST']) && 'localhost' === $_SERVER['HTTP_HOST'] ? time() : '1.0.0');
define('RACP_DIR_URL', plugin_dir_url(__FILE__));
define('RACP_DIR_PATH', plugin_dir_path(__FILE__));

if (!class_exists('RACPPlugin')) {
	class RACPPlugin
	{

		function __construct()
		{
			add_action('init', [$this, 'onInit']);

			add_action('init', [$this, 'racp_custom_post_type']);
			add_action('init', [$this, 'racp_register_taxonomies']);
			add_action('admin_menu', [$this, 'racp_register_my_custom_menu_page']);

			add_shortcode('profile', [$this,'racp_profile_tag_func']);
		}

		// Register block if exists
		function onInit()
		{
			if (file_exists(__DIR__ . '/build')) {
				register_block_type(__DIR__ . '/build');
			}
		}



		// function racp_profile_tag_func($atts)
		// {
		// 	return "{$atts['main']}";
		// }

function racp_profile_tag_func( $atts ) {
	$atts = shortcode_atts( array(
		'name' => 'Ruhul',
		'age' => 25
	), $atts, 'profile' );

	return "name: {$atts['name']} <br> age:{$atts['age']} ";
}




		// Custom Post Type
		function racp_custom_post_type()
		{
			register_post_type(
				'racp_product',
				array(
					'labels'      => array(
						'name'          => __('Products', 'custom-post'),
						'singular_name' => __('Product', 'custom-post'),
					),
					'public'       => true,
					'has_archive'  => true,
					'rewrite'      => array('slug' => 'products'),
					'menu_icon'    => 'dashicons-cart', // Custom icon
					'supports'     => array('title', 'editor', 'thumbnail', 'excerpt'),
					'show_in_rest' => true, // Enable Gutenberg & REST API
				)
			);
		}

		// Taxonomies
		function racp_register_taxonomies()
		{
			// Product Category
			register_taxonomy(
				'product_category',
				'racp_product',
				array(
					'label'        => __('Product Categories', 'custom-post'),
					'rewrite'      => array('slug' => 'product-category'),
					'hierarchical' => true,
					'show_in_rest' => true,
				)
			);

			// Product Tags
			register_taxonomy(
				'product_tag',
				'racp_product',
				array(
					'label'        => __('Product Tags', 'custom-post'),
					'rewrite'      => array('slug' => 'product-tag'),
					'hierarchical' => false,
					'show_in_rest' => true,
				)
			);
		}

		/**
		 * Register a custom menu page.
		 */
		function racp_register_my_custom_menu_page()
		{
			add_menu_page(
				'Custom Page Title',     // Page Title
				'Custom Menu',           // Menu Title
				'manage_options',        // Capability
				'custom-menu',      // Menu Slug
				array($this, 'my_custom_menu_page'),   // Callback function 
				'dashicons-admin-generic', // Icon
				6                       // Position
			);
			add_submenu_page(
				'custom-menu',                 // Parent slug
				'Sub Menu',             // Page title
				'Sub Menu',             // Menu title
				'manage_options',              // Capability
				'sub-menu',             // Menu slug
				array($this, 'my_sub_menu_page') // Callback function
			);
			add_submenu_page(
				'themes.php',                 // Parent slug
				'Sub Menu 2',             // Page title
				'Sub Menu 2',             // Menu title
				'manage_options',              // Capability
				'sub-menu-2',             // Menu slug
				array($this, 'my_sub_menu_page_2') // Callback function
			);
		}



		// Callback function
		function my_custom_menu_page()
		{
			echo '<div class="wrap">';
			echo '<h1>Welcome to My Custom Menu</h1>';
			echo '<p>This is custom page content.</p>';
			echo '</div>';
		}
		function my_sub_menu_page()
		{
			echo '<div class="wrap">';
			echo '<h1>Welcome to Sub Menu</h1>';
			echo '<p>This is sub menu content.</p>';
			echo '</div>';
		}
		function my_sub_menu_page_2()
		{
			echo '<div class="wrap">';
			echo '<h1>Welcome to Sub Menu 2</h1>';
			echo '<p>This is custom sub menu content 2.</p>';
			echo '</div>';
		}
	}

	new RACPPlugin();
}


// Flush rewrite rules on activation
function racp_activate()
{
	(new RACPPlugin())->racp_custom_post_type();
	flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'racp_activate');

// Flush rewrite rules on deactivation
function racp_deactivate()
{
	flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'racp_deactivate');
