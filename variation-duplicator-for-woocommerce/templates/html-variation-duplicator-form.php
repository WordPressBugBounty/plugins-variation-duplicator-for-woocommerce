<?php
/**
 * Template: Variation Image Duplicator Form.
 *
 * Renders the image-copy controls inside each variation panel on the
 * WooCommerce product edit screen.
 *
 * @package StorePress\VariationDuplicator
 * @since   1.0.0
 * @version 2.0.9
 */

declare( strict_types=1 );

namespace StorePress\VariationDuplicator;

use WC_Product;
use WC_Product_Variation;

defined( 'ABSPATH' ) || die( 'Keep Silent' );

/**
 * Template variables injected by the caller.
 *
 * @var WC_Product $product Parent variable product.
 * @var int $variation_id Current variation post ID.
 * @var int $parent_id Parent product post ID.
 * @var WC_Product $variation Current variation product object.
 * @var array<int, int> $child_ids All child variation IDs.
 */
?>

<div class="woo-variable-image-duplicator-wrapper form-row form-row-full">
	<div class="form-field form-row form-row-first">
		<fieldset class="form-field variable_image_duplicate_type_form_field">
			<ul class="wc-radios">
				<li>
					<label>
						<input name="variable_image_duplicate_type[<?php echo absint( $variation_id ); ?>]" value="from" type="radio" class="no-track-change variable-image-duplicate-type">
						<?php esc_html_e( 'Copy Gallery From', 'variation-duplicator-for-woocommerce' ); ?>
						<?php echo wc_help_tip( esc_attr__( 'Select the variation whose gallery images you want to reuse.', 'variation-duplicator-for-woocommerce' ) ); ?>
					</label>
				</li>
				<li>
					<label>
						<input name="variable_image_duplicate_type[<?php echo absint( $variation_id ); ?>]" value="to" type="radio" class="no-track-change variable-image-duplicate-type">
						<?php esc_html_e( 'Use This Gallery To', 'variation-duplicator-for-woocommerce' ); ?>
						<?php echo wc_help_tip( esc_attr__( 'The selected variation(s) will get the same gallery images. Any images they already have will be replaced.', 'variation-duplicator-for-woocommerce' ) ); ?>
					</label>
				</li>
			</ul>
			<?php
			// @TODO: Copy Gallery from Another variation | variable | simple Product
			?>
		</fieldset>
	</div>

	<div class="form-field form-row form-row-last">

		<!-- FROM SELECT -->
		<p class="variable-list variable-image-duplicate-from">
			<label for="variation_image_from_<?php echo absint( $variation_id ); ?>">
				<?php esc_html_e( 'Parent / Variation Products:', 'variation-duplicator-for-woocommerce' ); ?>
				<a target="_blank" href="https://getwooplugins.com/documentation/variation-duplicator-for-woocommerce/#add-variation-image"><?php esc_html_e( 'See how it works', 'variation-duplicator-for-woocommerce' ); ?></a>
			</label>

			<select id="variation_image_from_<?php echo absint( $variation_id ); ?>" data-allow_clear="true"
					data-placeholder="<?php esc_attr_e( 'Parent / Variation Products:', 'variation-duplicator-for-woocommerce' ); ?>"
					class="variable-image-duplicate-select"
					name="variable_image_duplicate_from[<?php echo absint( $variation_id ); ?>]">

				<option value="" data-thumbnail_url=""></option>

				<?php

				$image_id    = absint( $product->get_image_id( 'edit' ) );
				$gallery_ids = wp_parse_id_list( $product->get_gallery_image_ids( 'edit' ) );

				if ( 0 === $image_id && count( $gallery_ids ) > 0 ) {
					$image_id = current( $gallery_ids );
					$image_id = is_numeric( $image_id ) ? absint( $image_id ) : 0;
				}

				$placeholder_image_url = wc_placeholder_img_src( 'thumbnail' );
				$product_image_url     = wp_get_attachment_image_url( $image_id );
				$product_image_url     = $product_image_url ? $product_image_url : $placeholder_image_url;

				$image_url = 0 === $image_id ? $placeholder_image_url : $product_image_url;

				$product_name = $product->get_name();

				$option_text = sprintf( '#%s - %s', $parent_id, wp_trim_words( $product_name, 5 ) );

				// Product ID Loop.
				printf( '<optgroup label="%s">', esc_attr__( 'Parent Product', 'variation-duplicator-for-woocommerce' ) );
				printf( '<option %2$s value="%1$s" data-thumbnail_url="%4$s">%3$s</option>', absint( $parent_id ), disabled( empty( $image_id ), true, false ), esc_html( $option_text ), esc_url( $image_url ) );
				echo '</optgroup>';


				// Variation ID Loop.
				if ( count( $child_ids ) > 0 ) {
					printf( '<optgroup label="%s">', esc_attr__( 'Variation Product', 'variation-duplicator-for-woocommerce' ) );
					foreach ( $child_ids as $child_id ) {

						$variation = wc_get_product_object( 'variation', $child_id );

						if ( ! ( $variation instanceof WC_Product_Variation ) ) {
							continue;
						}

						$image_id              = absint( $variation->get_image_id( 'edit' ) );
						$placeholder_image_url = wc_placeholder_img_src( 'thumbnail' );

						$product_image_url = wp_get_attachment_image_url( $image_id );
						$product_image_url = $product_image_url ? $product_image_url : $placeholder_image_url;

						$image_url = 0 === $image_id ? $placeholder_image_url : $product_image_url;

						$variation_name = $variation->get_attribute_summary();

						$option_text = sprintf( '#%s - %s', $child_id, wp_trim_words( $variation_name, 6 ) );

						printf( '<option %2$s value="%1$s" data-thumbnail_url="%4$s">%3$s</option>', absint( $child_id ), disabled( empty( $image_id ), true, false ), esc_html( $option_text ), esc_url( $image_url ) );

					}
					echo '</optgroup>';
				}
				?>
			</select>
		</p>

		<!-- TO SELECT -->
		<p class="variable-list variable-image-duplicate-to">
			<label for="variation_image_to_<?php echo absint( $variation_id ); ?>">
				<?php esc_html_e( 'Variations:', 'variation-duplicator-for-woocommerce' ); ?>
				<a target="_blank" href="https://getwooplugins.com/documentation/variation-duplicator-for-woocommerce/#set-variation-image"><?php esc_html_e( 'See how it works', 'variation-duplicator-for-woocommerce' ); ?></a>
			</label>

			<select id="variation_image_to_<?php echo absint( $variation_id ); ?>" multiple="multiple"
					data-placeholder="<?php esc_attr_e( 'Variation Products:', 'variation-duplicator-for-woocommerce' ); ?>"
					class="variable-image-duplicate-select multiselect "
					name="variable_image_duplicate_to[<?php echo absint( $variation_id ); ?>][]">
				<?php
				foreach ( $child_ids as $child_id ) {

					$variation = wc_get_product_object( 'variation', $child_id );

					if ( ! ( $variation instanceof WC_Product_Variation ) ) {
						continue;
					}

					$variation_name = $variation->get_attribute_summary();

					$option_text = sprintf( '#%s - %s', $child_id, wp_trim_words( $variation_name, 8 ) );

					printf( '<option value="%s">%s</option>', absint( $child_id ), esc_html( $option_text ) );
				}
				?>
			</select>

			<span class="button-wrapper">
					<button class="button select_all_variations"><?php esc_html_e( 'Select all', 'variation-duplicator-for-woocommerce' ); ?></button>
					<button class="button select_no_variations"><?php esc_html_e( 'Select none', 'variation-duplicator-for-woocommerce' ); ?></button>
			</span>
		</p>

		<div class="variable-list variable-image-duplicate-to-notice">
			<p class="notice"><?php esc_html_e( 'Variation Gallery not set. Please add variation images first.', 'variation-duplicator-for-woocommerce' ); ?></p>
		</div>

	</div>

	<?php wp_nonce_field( 'variable_image_duplicator_action', 'variable_image_duplicator_nonce' ); ?>
	<?php
	/**
	 * Fires after the variation image duplicator form controls.
	 *
	 * @param WC_Product $variation Current variation product object.
	 * @param WC_Product $product Parent variable product.
	 *
	 * @since 1.0.0
	 */
	do_action( 'woo_variation_duplicator_form', $variation, $product );
	?>

	<div class="clear"></div>
</div> <!-- .variation-image-duplicator-wrapper -->
