<?php
/**
 * Plugin Utility Helper Trait File.
 *
 * @package    StorePress/VariationDuplicator
 * @since      1.0.0
 * @version    1.0.0
 */

declare( strict_types=1 );

namespace StorePress\VariationDuplicator\Traits;

defined( 'ABSPATH' ) || die( 'Keep Silent' );

use StorePress\AdminUtils\Traits\HelperMethodsTrait;
use StorePress\AdminUtils\Traits\PluginCommonTrait;
use StorePress\VariationDuplicator\Containers\Container;
use function StorePress\VariationDuplicator\get_container;
use function StorePress\VariationDuplicator\get_plugin_file;

/**
 * Provides plugin file path, container, logging, and service accessors.
 *
 * @name PluginUtilityTrait
 * @since 1.0.0
 */
trait PluginUtilityTrait {

	use PluginCommonTrait;
	use HelperMethodsTrait;

	// =====================================================================
	// Plugin Identity Methods
	// =====================================================================

	/**
	 * Returns the absolute path to the plugin entry file.
	 *
	 * @return  string
	 * @since   1.0.0
	 * @see     get_container()
	 * @example $this->plugin_file(); // '/path/to/variation-duplicator-for-woocommerce.php'
	 */
	public function plugin_file(): string {
		return get_plugin_file();
	}

	// =====================================================================
	// Container Access Methods
	// =====================================================================

	/**
	 * Returns the plugin's DI container instance.
	 *
	 * @return  Container
	 * @since   1.0.0
	 * @see     plugin_file()
	 * @example $this->get_container()->get( Settings::class );
	 */
	public function get_container(): Container {
		return get_container();
	}

	// =====================================================================
	// Logging
	// =====================================================================

	/**
	 * Whether logging is enabled via plugin settings.
	 *
	 * @return bool
	 * @since  1.0.0
	 */
	public function is_log_enabled(): bool {
		return true;
	}
}
