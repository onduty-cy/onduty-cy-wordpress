<?php
/**
 * Block render. $attributes come from block.json.
 *
 * @package OndutyCy
 */

defined( 'ABSPATH' ) || exit;

$onduty_cy_atts = Onduty_Cy_Settings::clean( (array) $attributes );
unset( $onduty_cy_atts['credit'] );
printf( '<div %s>%s</div>', get_block_wrapper_attributes(), Onduty_Cy_Render::render( $onduty_cy_atts ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the renderer.
