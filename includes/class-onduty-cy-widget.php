<?php
/**
 * Classic widget, for themes that still use widget areas.
 *
 * @package OndutyCy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Widget.
 */
class Onduty_Cy_Widget extends WP_Widget {

	/** Constructor. */
	public function __construct() {
		parent::__construct(
			'onduty_cy',
			__( 'On-duty Pharmacies Cyprus', 'onduty-cy' ),
			array(
				'description'                 => __( "Today's or tomorrow's on-duty pharmacies in a district of Cyprus.", 'onduty-cy' ),
				'customize_selective_refresh' => true,
			)
		);
	}

	/**
	 * Front end.
	 *
	 * @param array $args     Sidebar arguments.
	 * @param array $instance Settings.
	 */
	public function widget( $args, $instance ) {
		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup from the theme.
		echo Onduty_Cy_Render::render( wp_parse_args( (array) $instance, Onduty_Cy_Render::defaults() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the renderer.
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup from the theme.
	}

	/**
	 * Settings form.
	 *
	 * @param array $instance Settings.
	 * @return string
	 */
	public function form( $instance ) {
		$i = wp_parse_args( (array) $instance, Onduty_Cy_Render::defaults() );
		Onduty_Cy_Settings::fields(
			$i,
			function ( $key ) {
				return array( $this->get_field_id( $key ), $this->get_field_name( $key ) );
			}
		);
		return '';
	}

	/**
	 * Save.
	 *
	 * @param array $new_instance New.
	 * @param array $old_instance Old.
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		return Onduty_Cy_Settings::clean( (array) $new_instance );
	}
}
