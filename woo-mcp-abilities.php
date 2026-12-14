<?php
/**
 * Plugin Name: WooCommerce MCP Abilities
 * Description: Native WooCommerce administration abilities for the WordPress MCP Adapter.
 * Version: 0.1.0-dev
 * Requires at least: 6.9
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * License: GPL-2.0-or-later
 * Text Domain: woo-mcp-abilities
 */

namespace Weblia\WooMcpAbilities;

defined( 'ABSPATH' ) || exit;

add_action( 'wp_abilities_api_categories_init', static function () {
	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wp_register_ability_category' ) ) {
		return;
	}

	wp_register_ability_category( 'woo-mcp', array(
		'label'       => __( 'WooCommerce MCP', 'woo-mcp-abilities' ),
		'description' => __( 'WooCommerce administration operations.', 'woo-mcp-abilities' ),
	) );
} );
