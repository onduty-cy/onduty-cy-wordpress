<?php
/**
 * Settings > On-duty Pharmacies: site-wide defaults and the opt-in link.
 *
 * @package OndutyCy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings.
 */
final class Onduty_Cy_Settings {

	const OPTION = 'onduty_cy_settings';

	/** Hooks. */
	public static function init() {
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( ONDUTY_CY_FILE ), array( __CLASS__, 'action_link' ) );
	}

	/**
	 * Saved settings with defaults. The link back to onduty.cy is off until the site owner turns it on.
	 *
	 * @return array
	 */
	public static function get() {
		$o = get_option( self::OPTION, array() );
		return wp_parse_args(
			is_array( $o ) ? $o : array(),
			array(
				'district' => 'all',
				'lang'     => '',
				'credit'   => false,
			)
		);
	}

	/**
	 * Sanitises any set of options (settings page, widget, block).
	 *
	 * @param array $in Raw.
	 * @return array
	 */
	public static function clean( $in ) {
		$out = array();
		if ( isset( $in['district'] ) ) {
			$out['district'] = in_array( $in['district'], Onduty_Cy_Data::DISTRICTS, true ) ? $in['district'] : 'all';
		}
		if ( isset( $in['day'] ) ) {
			$out['day'] = 'tomorrow' === $in['day'] ? 'tomorrow' : 'today';
		}
		if ( isset( $in['limit'] ) ) {
			$out['limit'] = max( 0, min( 20, absint( $in['limit'] ) ) );
		}
		if ( isset( $in['lang'] ) ) {
			$out['lang'] = isset( Onduty_Cy_Render::LOCALES[ $in['lang'] ] ) ? $in['lang'] : '';
		}
		if ( isset( $in['title'] ) ) {
			$out['title'] = sanitize_text_field( $in['title'] );
		}
		$out['credit'] = ! empty( $in['credit'] );
		return $out;
	}

	/** Registers the option. */
	public static function register() {
		register_setting(
			'onduty_cy',
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => static function ( $in ) {
					$c = Onduty_Cy_Settings::clean( (array) $in );
					return array(
						'district' => $c['district'] ?? 'all',
						'lang'     => $c['lang'] ?? '',
						'credit'   => $c['credit'],
					);
				},
				'default'           => array(),
			)
		);
	}

	/** Menu entry. */
	public static function menu() {
		add_options_page( __( 'On-duty Pharmacies Cyprus', 'onduty-cy' ), __( 'On-duty Pharmacies', 'onduty-cy' ), 'manage_options', 'onduty-cy', array( __CLASS__, 'page' ) );
	}

	/**
	 * Settings link on the Plugins screen.
	 *
	 * @param array $links Links.
	 * @return array
	 */
	public static function action_link( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=onduty-cy' ) ) . '">' . esc_html__( 'Settings', 'onduty-cy' ) . '</a>' );
		return $links;
	}

	/**
	 * Shared form fields for the settings page and the widget.
	 *
	 * @param array    $v     Values.
	 * @param callable $field Returns [id, name] for a key.
	 * @param bool     $page  Whether this is the settings page (no per-box fields).
	 */
	public static function fields( $v, $field, $page = false ) {
		$names = array(
			'all' => __( 'All of Cyprus', 'onduty-cy' ),
			'nic' => __( 'Nicosia', 'onduty-cy' ),
			'lim' => __( 'Limassol', 'onduty-cy' ),
			'lar' => __( 'Larnaca', 'onduty-cy' ),
			'paf' => __( 'Paphos', 'onduty-cy' ),
			'fam' => __( 'Famagusta', 'onduty-cy' ),
		);
		$langs = array(
			''   => __( 'Same as the site', 'onduty-cy' ),
			'el' => 'Ελληνικά',
			'en' => 'English',
			'ru' => 'Русский',
			'uk' => 'Українська',
			'pl' => 'Polski',
			'he' => 'עברית',
			'ar' => 'العربية',
		);
		$row = static function ( $label, $key, $control ) use ( $field ) {
			list( $id ) = $field( $key );
			printf( '<p><label for="%1$s">%2$s</label><br>%3$s</p>', esc_attr( $id ), esc_html( $label ), $control ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- controls are escaped below.
		};
		$select = static function ( $key, $options, $value ) use ( $field ) {
			list( $id, $name ) = $field( $key );
			$h = sprintf( '<select id="%s" name="%s">', esc_attr( $id ), esc_attr( $name ) );
			foreach ( $options as $k => $label ) {
				$h .= sprintf( '<option value="%s"%s>%s</option>', esc_attr( $k ), selected( (string) $value, (string) $k, false ), esc_html( $label ) );
			}
			return $h . '</select>';
		};
		if ( ! $page ) {
			list( $tid, $tname ) = $field( 'title' );
			$row( __( 'Heading (leave empty for the automatic one)', 'onduty-cy' ), 'title', sprintf( '<input class="widefat" type="text" id="%s" name="%s" value="%s">', esc_attr( $tid ), esc_attr( $tname ), esc_attr( $v['title'] ?? '' ) ) );
		}
		$row( __( 'District', 'onduty-cy' ), 'district', $select( 'district', $names, $v['district'] ?? 'all' ) );
		if ( ! $page ) {
			$row( __( 'Day', 'onduty-cy' ), 'day', $select( 'day', array( 'today' => __( 'Today', 'onduty-cy' ), 'tomorrow' => __( 'Tomorrow', 'onduty-cy' ) ), $v['day'] ?? 'today' ) );
			list( $lid, $lname ) = $field( 'limit' );
			$row( __( 'Pharmacies per district (0 shows all)', 'onduty-cy' ), 'limit', sprintf( '<input type="number" min="0" max="20" id="%s" name="%s" value="%d">', esc_attr( $lid ), esc_attr( $lname ), (int) ( $v['limit'] ?? 0 ) ) );
		}
		$row( __( 'Language', 'onduty-cy' ), 'lang', $select( 'lang', $langs, $v['lang'] ?? '' ) );
	}

	/** The settings page. */
	public static function page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$v = self::get();
		echo '<div class="wrap"><h1>' . esc_html__( 'On-duty Pharmacies Cyprus', 'onduty-cy' ) . '</h1>';
		echo '<p>' . esc_html__( 'Add the list anywhere with the "On-duty Pharmacies" block, the widget, or the shortcode [onduty_cy district="paf"]. District codes: nic, lim, lar, paf, fam. Add day="tomorrow" for tomorrow.', 'onduty-cy' ) . '</p>';
		echo '<form method="post" action="options.php">';
		settings_fields( 'onduty_cy' );
		self::fields(
			$v,
			static function ( $key ) {
				return array( 'onduty-cy-' . $key, self::OPTION . '[' . $key . ']' );
			},
			true
		);
		printf(
			'<p><label><input type="checkbox" name="%s[credit]" value="1"%s> %s</label></p>',
			esc_attr( self::OPTION ),
			checked( $v['credit'], true, false ),
			esc_html__( 'Add a "Map and full list on onduty.cy" link under the list. Off unless you turn it on.', 'onduty-cy' )
		);
		submit_button();
		echo '</form><p class="description">' . esc_html__( 'The list is downloaded from onduty.cy at most every 30 minutes and kept on your site, so it keeps working if the service is briefly unavailable. No visitor data is sent.', 'onduty-cy' ) . '</p></div>';
	}
}
