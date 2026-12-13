<?php
/**
 * Plugin Deactivation Feedback Integration File.
 *
 * Handles the deactivation feedback dialog for the plugin.
 *
 * @package    StorePress/VariationDuplicator
 * @since      1.0.0
 * @version    1.0.0
 */

declare( strict_types=1 );

namespace StorePress\VariationDuplicator\Integrations;

use StorePress\AdminUtils\Abstracts\AbstractDeactivationFeedback;
use StorePress\AdminUtils\Traits\SingletonTrait;
use StorePress\VariationDuplicator\Traits\PluginUtilityTrait;

defined( 'ABSPATH' ) || die( 'Keep Silent' );

/**
 * Handles the deactivation feedback dialog for the plugin.
 *
 * @name DeactivationFeedback
 */
class DeactivationFeedback extends AbstractDeactivationFeedback {

	use SingletonTrait;
	use PluginUtilityTrait;

	/**
	 * Get deactivation title.
	 *
	 * @return string
	 * @since 0.0.1
	 */
	public function title(): string {
		$name = $this->get_plugin_name();

		/* translators: %s: Plugin name. */

		return sprintf( esc_html__( 'QUICK FEEDBACK from %s', 'variation-duplicator-for-woocommerce' ), esc_html( $name ) );
	}

	/**
	 * Returns the dialog sub-title text.
	 *
	 * @return string
	 * @since 0.0.1
	 */
	public function sub_title(): string {
		return esc_html__( 'May we have a little info about why you are deactivating?', 'variation-duplicator-for-woocommerce' );
	}

	/**
	 * Set API URL to send feedback.
	 *
	 * @return string
	 * @since 0.0.1
	 * @example https://example.com/wp-json/__NAMESPACE__/v1/deactivate
	 */
	public function api_url(): string {
		return 'https://stats.storepress.com/wp-json/storepress/v1/deactivations/';
	}

	/**
	 * Get saved settings data.
	 *
	 * @return array<string, mixed>
	 * @since 0.0.1
	 */
	public function options(): array {
		return array();
	}

	/**
	 * Returns the dialog action buttons configuration.
	 *
	 * @return array<int, array<string, mixed>>
	 * @since 0.0.1
	 */
	public function get_buttons(): array {

		return array(
			array(
				'type'       => 'button',
				'label'      => esc_html__( 'Send feedback &amp; Deactivate', 'variation-duplicator-for-woocommerce' ),
				'attributes' => array(
					'disabled'        => true,
					'type'            => 'submit',
					'data-action'     => 'submit',
					'data-label'      => esc_html__( 'Send feedback &amp; Deactivate', 'variation-duplicator-for-woocommerce' ),
					'data-processing' => esc_html__( 'Deactivate...', 'variation-duplicator-for-woocommerce' ),
					'class'           => array( 'button', 'button-primary' ),
				),
				'spinner'    => true,
			),
			array(
				'type'       => 'link',
				'label'      => esc_html__( 'Skip &amp; Deactivate', 'variation-duplicator-for-woocommerce' ),
				'attributes' => array(
					'href'  => '#',
					'class' => array( 'skip-deactivate' ),
				),
			),
		);
	}

	/**
	 * Returns the deactivation reason options shown in the dialog.
	 *
	 * @return array<string, array<string, mixed>>
	 * @since 0.0.1
	 */
	public function get_reasons(): array {
		$current_user = wp_get_current_user();
		$name         = $this->get_plugin_name();

		return array(
			'temporary_deactivation'        => array(
				'title' => esc_html__( 'It\'s a temporary deactivation.', 'variation-duplicator-for-woocommerce' ),
			),

			'dont_know_about'               => array(
				'title'   => esc_html__( 'I couldn\'t understand how to make it work.', 'variation-duplicator-for-woocommerce' ),
				/* translators: %s: Plugin name. */
				'message' => sprintf( esc_html__( 'Its Plugin %s.', 'variation-duplicator-for-woocommerce' ), esc_html( $name ) ),
			),

			'no_longer_needed'              => array(
				'title' => esc_html__( 'I no longer need the plugin.', 'variation-duplicator-for-woocommerce' ),
			),

			'found_a_better_plugin'         => array(
				'title' => esc_html__( 'I found a better plugin.', 'variation-duplicator-for-woocommerce' ),
				'input' => array(
					'placeholder' => esc_html__( 'Please let us know which one', 'variation-duplicator-for-woocommerce' ),
				),
			),

			'broke_site_layout'             => array(
				'title'   => wp_kses_post( __( 'The plugin <strong>broke my layout</strong> or some functionality.', 'variation-duplicator-for-woocommerce' ) ),
				'message' => wp_kses_post( __( '<a target="_blank" href="https://getwooplugins.com/tickets/">Please open a support ticket</a>, we will fix it immediately.', 'variation-duplicator-for-woocommerce' ) ),
			),

			'plugin_setup_help'             => array(
				'title'   => wp_kses_post( __( 'I need someone to <strong>setup this plugin.</strong>', 'variation-duplicator-for-woocommerce' ) ),
				'input'   => array(
					'placeholder' => esc_html__( 'Your email address.', 'variation-duplicator-for-woocommerce' ),
					'value'       => sanitize_email( $current_user->user_email ),
				),
				'message' => wp_kses_post( __( 'Please provide your email address to contact with you <br>and help you to set up and configure this plugin.', 'variation-duplicator-for-woocommerce' ) ),
			),

			'plugin_config_too_complicated' => array(
				'title'   => wp_kses_post( __( 'The plugin is <strong>too complicated to configure.</strong>', 'variation-duplicator-for-woocommerce' ) ),
				'message' => wp_kses_post( __( '<a target="_blank" href="https://getwooplugins.com/documentation/woocommerce-variation-swatches/">Have you checked our documentation?</a>.', 'variation-duplicator-for-woocommerce' ) ),
			),

			'need_specific_feature'         => array(
				'title' => esc_html__( 'I need specific feature that you don\'t support.', 'variation-duplicator-for-woocommerce' ),

				'input' => array(
					'placeholder' => esc_html__( 'Please share with us.', 'variation-duplicator-for-woocommerce' ),
				),
			),

			'other'                         => array(
				'title' => esc_html__( 'Other', 'variation-duplicator-for-woocommerce' ),
				'input' => array(
					'placeholder' => esc_html__( 'Please share the reason', 'variation-duplicator-for-woocommerce' ),
				),
			),
		);
	}
}
