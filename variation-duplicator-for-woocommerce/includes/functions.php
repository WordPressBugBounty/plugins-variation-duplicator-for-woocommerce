<?php
/**
 * Plugin Utility Functions File.
 *
 * @package    StorePress/VariationDuplicator
 * @since      1.0.0
 * @version    1.0.0
 */

declare( strict_types=1 );

namespace StorePress\VariationDuplicator;

defined( 'ABSPATH' ) || die( 'Keep Silent' );

use StorePress\VariationDuplicator\Containers\Container;

// =====================================================================
// Container & Service Access Functions
// =====================================================================

/**
 * Returns the plugin DI container singleton.
 *
 * @return Container
 * @since  1.0.0
 */
function get_container(): Container {
	return Container::instance();
}

/**
 * Returns the absolute path to the main plugin file.
 *
 * @return string
 * @since  1.0.0
 */
function get_plugin_file(): string {
	return constant( 'VARIATION_DUPLICATOR_FOR_WOOCOMMERCE_PLUGIN_FILE' );
}
