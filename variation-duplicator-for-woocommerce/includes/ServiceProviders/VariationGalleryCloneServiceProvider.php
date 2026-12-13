<?php
	/**
	 * Variation Image Clone Service Provider Class File.
	 *
	 * Manages service registration and bootstrapping for the plugin's dependency
	 * injection container. Handles the lifecycle of plugin services including
	 * registration and initialization.
	 *
	 * @package    StorePress/VariationDuplicator
	 * @since      1.0.0
	 * @version    1.0.0
	 */

	declare( strict_types=1 );

	namespace StorePress\VariationDuplicator\ServiceProviders;

	defined( 'ABSPATH' ) || die( 'Keep Silent' );

	use StorePress\AdminUtils\Abstracts\AbstractServiceProvider;
	use StorePress\AdminUtils\Traits\SingletonTrait;
	use StorePress\VariationDuplicator\Features\VariationGalleryClone;
	use StorePress\VariationDuplicator\Traits\PluginUtilityTrait;

	/**
	 * Registers and boots all plugin service providers.
	 *
	 * @name VariationGalleryCloneServiceProvider
	 *
	 * @phpstan-consistent-constructor
	 */
class VariationGalleryCloneServiceProvider extends AbstractServiceProvider {

	use SingletonTrait;
	use PluginUtilityTrait;

	// =====================================================================
	// Service Lifecycle Methods
	// =====================================================================

	/**
	 * Registers the Variation Image Clone service factory into the DI container.
	 *
	 * @since  1.0.0
	 * @return void
	 * @see    boot()
	 */
	public function register(): void {
		$this->get_container()->register(
			VariationGalleryClone::class,
			function () {
				return VariationGalleryClone::instance();
			}
		);
	}

	/**
	 * Resolves and boots the Variation Image Clone service from the DI container.
	 *
	 * @since  1.0.0
	 * @return void
	 * @see    register()
	 */
	public function boot(): void {
		$this->get_container()->get( VariationGalleryClone::class );
	}
}
