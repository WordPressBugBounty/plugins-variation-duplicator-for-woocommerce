<?php
/**
 * Variation image clone
 *
 * @package    StorePress/VariationDuplicator
 * @since      1.0.0
 * @version    1.0.0
 */

declare( strict_types=1 );

namespace StorePress\VariationDuplicator\Features;

use StorePress\AdminUtils\Traits\SingletonTrait;
use StorePress\VariationDuplicator\Traits\PluginUtilityTrait;
use WC_Product;
use WC_Product_Variable;
use WC_Product_Variation;
use WP_Post;

defined( 'ABSPATH' ) || die( 'Keep Silent' );

/**
 * VariationImageClone Class.
 *
 * @name  VariationGalleryClone
 * @since 1.0.0
 * @phpstan-consistent-constructor
 */
class VariationGalleryClone {
	use SingletonTrait;
	use PluginUtilityTrait;

	/**
	 * Loads includes.
	 *
	 * @since 1.0.0
	 *
	 * @see   hooks()
	 */
	protected function __construct() {
		$this->hooks();

		/**
		 * Variation image clone loaded.
		 *
		 * @since 1.0.0
		 */
		do_action( 'variation_duplicator_for_woocommerce_variation_image_clone_loaded', $this );
	}

	/**
	 * Hooks.
	 *
	 * @since 1.0.0
	 */
	public function hooks(): void {
		add_action( 'woocommerce_product_after_variable_attributes', array( $this, 'handle_form' ), 10, 3 );
		add_action( 'woocommerce_save_product_variation', array( $this, 'handle_prepare' ), 999 );
		add_action( 'woo_variation_duplicator_load_variations', array( $this, 'handle_notice' ) );
	}

	/**
	 * Form.
	 *
	 * @param int                  $loop Loop.
	 * @param array<string, mixed> $variation_data Variation data.
	 * @param WP_Post              $variation Variation.
	 *
	 * @return void
	 */
	public function handle_form( int $loop, array $variation_data, WP_Post $variation ): void {
		/**
		 * Filter to disable variation duplicator image clone.
		 *
		 * @param bool $disable Whether to disable image clone.
		 * @param int $loop Loop counter.
		 * @param array<string, mixed> $variation_data Variation data.
		 * @param WP_Post $variation Variation object.
		 *
		 * @since 1.0.0
		 */
		if ( apply_filters( 'disable_variation_duplicator_for_woocommerce_image_clone', false, $loop, $variation_data, $variation ) ) {
			return;
		}

		$variation_id = absint( $variation->ID );
		$parent_id    = wp_get_post_parent_id( $variation_id );
		$product      = wc_get_product( $parent_id );

		if ( ! $product ) {
			return;
		}

		$child_ids = $product->get_children();
		$child_ids = array_diff( $child_ids, array( $variation_id ) );

		$variation = wc_get_product_object( 'variation', $variation_id );

		include $this->templates_path() . '/html-variation-duplicator-form.php';
	}

	/**
	 * Notice.
	 *
	 * @return void
	 */
	public function handle_notice(): void {
		$results = get_transient( 'woo_variation_duplicator_image_cloned' );

		if ( $results ) {
			printf( '<div class="inline notice variation-duplicator-for-woocommerce-notice"><p>%s</p></div>', esc_html__( 'Variation gallery cloned.', 'variation-duplicator-for-woocommerce' ) );
			delete_transient( 'woo_variation_duplicator_image_cloned' );
		}
	}

	/**
	 * Prepare.
	 *
	 * @param int $variation_id Variation ID.
	 *
	 * @return void
	 */
	public function handle_prepare( int $variation_id ): void {

		if ( ! isset( $_POST['variable_image_duplicate_type'] ) ) {
			return;
		}

		if ( ! isset( $_POST['variable_image_duplicator_nonce'] ) ) {
			return;
		}

		/**
		 * Map_deep() keeps the array structure of $_POST and only sanitizes the leaf values.
		 *
		 * @var array<string, mixed> $data
		 */

		$data = map_deep( wp_unslash( $_POST ), 'sanitize_key' );


		$nonce = isset( $data['variable_image_duplicator_nonce'] ) && is_string( $data['variable_image_duplicator_nonce'] ) ? $data['variable_image_duplicator_nonce'] : '';

		if ( ! wp_verify_nonce( $nonce, 'variable_image_duplicator_action' ) ) {
			return;
		}


		/**
		 * Product Object.
		 *
		 * @var WC_Product_Variation $current_variation Variation product.
		 */
		$current_variation = wc_get_product_object( 'variation', $variation_id );

		if ( ! $current_variation ) {
			return;
		}

		$parent_product_id = $current_variation->get_parent_id();

		if ( ! current_user_can( 'edit_product', $parent_product_id ) ) {
			return;
		}

		$types = $data['variable_image_duplicate_type'] ?? array();
		$to    = $data['variable_image_duplicate_to'] ?? array();
		$from  = $data['variable_image_duplicate_from'] ?? array();

		$clone_type = is_array( $types ) && isset( $types[ $variation_id ] ) && is_string( $types[ $variation_id ] ) ? $types[ $variation_id ] : '';

		// To Post Data.
		$variation_to_destination_ids = is_array( $to ) && isset( $to[ $variation_id ] ) && is_array( $to[ $variation_id ] ) ? wp_parse_id_list( $to[ $variation_id ] ) : array();

		// From Post Data.
		$variation_from_source_id = is_array( $from ) && isset( $from[ $variation_id ] ) && is_numeric( $from[ $variation_id ] ) ? absint( $from[ $variation_id ] ) : 0;

		/**
		 * Action to prepare variation duplicator.
		 *
		 * @param WC_Product_Variation $current_variation Current variation object.
		 * @param string $clone_type Clone type.
		 * @param int[] $variation_to_destination_ids Variation images to.
		 * @param int $variation_from_source_id Variation image from.
		 *
		 * @since 1.0.0
		 */
		do_action( 'woo_variation_duplicator_prepare', $current_variation, $clone_type, $variation_to_destination_ids, $variation_from_source_id );

		// Set (this) variation image TO given variations.
		$is_cloned = false;
		if ( 'to' === $clone_type && ! $this->is_empty_array( $variation_to_destination_ids ) ) {

			foreach ( $variation_to_destination_ids as $id ) {

				$destination_variation = wc_get_product_object( 'variation', $id );

				$is_cloned = true;

				$this->save( $current_variation, $destination_variation );

				/**
				 * Action after variation image is saved to.
				 *
				 * @param WC_Product $selected_variation Selected variation object.
				 * @param WC_Product $current_variation Current variation object.
				 * @param int $parent_product_id Parent product ID.
				 *
				 * @since 1.0.0
				 */
				do_action( 'woo_variation_duplicator_image_saved_to', $current_variation, $destination_variation, $parent_product_id );
				clean_post_cache( $destination_variation->get_id() );
			}

			if ( $is_cloned ) {
				set_transient( 'woo_variation_duplicator_image_cloned', 'yes' );
			}
		}

		// Set variation gallery FROM chosen variation gallery or product gallery .
		if ( 'from' === $clone_type && $variation_from_source_id > 0 ) {

			$product_type = 'product_variation' === get_post_type( $variation_from_source_id ) ? 'variation' : 'variable';

			$source_variation = wc_get_product_object( $product_type, $variation_from_source_id );

			$this->save( $source_variation, $current_variation );

			/**
			 * Action after variation image is saved from.
			 *
			 * @param WC_Product $source_variation Source variation object.
			 * @param WC_Product $current_variation Destination variation object.
			 *
			 * @since 1.0.0
			 */
			do_action( 'woo_variation_duplicator_image_saved_from', $source_variation, $current_variation );
			clean_post_cache( $current_variation->get_id() );
			set_transient( 'woo_variation_duplicator_image_cloned', 'yes' );
		}

		clean_post_cache( $parent_product_id );
	}

	/**
	 * Save variation image.
	 *
	 * @param WC_Product $source Source variation object.
	 * @param WC_Product $destination Destination Variation object.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function save( WC_Product $source, WC_Product $destination ): void {

		if ( ! wp_doing_ajax() ) {
			return;
		}

		/**
		 * Filter variation image ID.
		 *
		 * @param string $image_id Image ID.
		 * @param WC_Product $source Variation object.
		 * @param WC_Product $destination Selected variation object.
		 *
		 * @since 1.0.0
		 */
		$image_id = apply_filters( 'woo_variation_duplicator_image_id', $source->get_image_id( 'edit' ), $source, $destination );


		$gallery_image_ids = wp_parse_id_list( $source->get_gallery_image_ids( 'edit' ) );

		/**
		 * Filter variation gallery image IDs.
		 *
		 * @param int[] $gallery_image_ids Gallery Image IDs.
		 * @param WC_Product $source Variation object.
		 * @param WC_Product $destination Selected variation object.
		 *
		 * @since 1.0.0
		 */
		$gallery_image_ids = apply_filters( 'woo_variation_duplicator_gallery_image_ids', $gallery_image_ids, $source, $destination );

		if ( absint( $image_id ) > 0 ) {
			$destination->set_image_id( $image_id );
		}

		if ( ! $this->is_empty_array( $gallery_image_ids ) ) {
			$destination->set_gallery_image_ids( $gallery_image_ids );
		}

		$destination->save();
	}
}
