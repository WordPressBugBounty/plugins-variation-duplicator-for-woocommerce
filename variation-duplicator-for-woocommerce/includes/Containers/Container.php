<?php
/**
 * Plugin Service Container.
 *
 * @package StorePress\VariationDuplicator\Containers
 * @since   2.0.9
 * @version 2.0.9
 */

	declare( strict_types=1 );

	namespace StorePress\VariationDuplicator\Containers;

	defined( 'ABSPATH' ) || die( 'Keep Silent' );

	use StorePress\AdminUtils\ServiceContainers\ServiceContainer;
	use StorePress\AdminUtils\Traits\SingletonTrait;

	/**
	 * Plugin service container.
	 *
	 * @name Container
	 *
	 * @phpstan-consistent-constructor
	 */
class Container extends ServiceContainer {
	use SingletonTrait;
}
