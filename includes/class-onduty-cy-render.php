<?php
/**
 * Turns the rota into accessible HTML. Used by the shortcode, the block and the widget.
 *
 * @package OndutyCy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Renderer.
 */
final class Onduty_Cy_Render {

	/** Languages the plugin ships with, mapped to WordPress locales. */
	const LOCALES = array(
		'el' => 'el',
		'en' => 'en_GB',
		'ru' => 'ru_RU',
		'uk' => 'uk',
		'pl' => 'pl_PL',
		'he' => 'he_IL',
		'ar' => 'ar',
	);

	/** Page on onduty.cy for each language and district, used only for the optional link. */
	const PAGES = array(
		'el' => array( '', 'farmakeia/' ),
		'en' => array( 'en/', 'en/pharmacies/' ),
		'ru' => array( 'ru/', 'ru/apteki/' ),
		'uk' => array( 'uk/', 'uk/apteky/' ),
		'pl' => array( 'pl/', 'pl/apteki/' ),
		'he' => array( 'he/', 'he/pharmacies/' ),
		'ar' => array( 'ar/', 'ar/pharmacies/' ),
	);

	/**
	 * Default options, merged with the site settings and then the per-use attributes.
	 *
	 * @return array
	 */
	public static function defaults() {
		$o = Onduty_Cy_Settings::get();
		return array(
			'district' => $o['district'],
			'day'      => 'today',
			'limit'    => 0,
			'lang'     => $o['lang'],
			'title'    => '',
		);
	}

	/**
	 * [onduty_cy district="paf" day="today" limit="0" lang="" title=""]
	 *
	 * @param array|string $atts Shortcode attributes.
	 * @return string
	 */
	public static function shortcode( $atts ) {
		return self::render( shortcode_atts( self::defaults(), (array) $atts, 'onduty_cy' ) );
	}

	/**
	 * Language code to show the box in: the attribute, else the site's language if supported, else English.
	 *
	 * @param string $lang Requested code or ''.
	 * @return string
	 */
	public static function lang( $lang ) {
		$lang = strtolower( (string) $lang );
		if ( isset( self::LOCALES[ $lang ] ) ) {
			return $lang;
		}
		$site = substr( determine_locale(), 0, 2 );
		return isset( self::LOCALES[ $site ] ) ? $site : 'en';
	}

	/**
	 * Renders the box.
	 *
	 * @param array $a Options.
	 * @return string
	 */
	public static function render( $a ) {
		$a        = wp_parse_args( $a, self::defaults() );
		$district = in_array( $a['district'], Onduty_Cy_Data::DISTRICTS, true ) ? $a['district'] : 'all';
		$offset   = 'tomorrow' === $a['day'] ? 1 : 0;
		$limit    = max( 0, (int) $a['limit'] );
		$lang     = self::lang( $a['lang'] );

		// Show the box in the chosen language even when WordPress itself has no language pack for it:
		// the plugin's own translation file is swapped in for this box only.
		$swap = self::lang( '' ) !== $lang;
		if ( $swap ) {
			self::use_language( $lang );
		}

		wp_enqueue_style( 'onduty-cy' );
		$html = self::box( $district, $offset, $limit, $lang, (string) $a['title'] );

		if ( $swap ) {
			self::use_language( null );
		}
		return $html;
	}

	/**
	 * Loads the plugin's strings for a language, or restores the site's when $lang is null.
	 *
	 * @param string|null $lang Language code.
	 */
	private static function use_language( $lang ) {
		unload_textdomain( 'onduty-cy', true );
		if ( null === $lang ) {
			load_plugin_textdomain( 'onduty-cy', false, dirname( plugin_basename( ONDUTY_CY_FILE ) ) . '/languages' );
			return;
		}
		if ( 'en' !== $lang ) {
			// load_textdomain() reads the .l10n.php file that sits next to this .mo path.
			load_textdomain( 'onduty-cy', ONDUTY_CY_DIR . 'languages/onduty-cy-' . self::LOCALES[ $lang ] . '.mo', self::LOCALES[ $lang ] );
		}
	}

	/**
	 * A date such as "Monday 9 November" in the box's language, without relying on WordPress language packs.
	 *
	 * @param string $key Y-m-d.
	 * @return string
	 */
	private static function date( $key ) {
		$t    = strtotime( $key . ' 12:00:00 UTC' );
		$days = array( __( 'Sunday', 'onduty-cy' ), __( 'Monday', 'onduty-cy' ), __( 'Tuesday', 'onduty-cy' ), __( 'Wednesday', 'onduty-cy' ), __( 'Thursday', 'onduty-cy' ), __( 'Friday', 'onduty-cy' ), __( 'Saturday', 'onduty-cy' ) );
		$mons = array(
			_x( 'January', 'month after a day number', 'onduty-cy' ),
			_x( 'February', 'month after a day number', 'onduty-cy' ),
			_x( 'March', 'month after a day number', 'onduty-cy' ),
			_x( 'April', 'month after a day number', 'onduty-cy' ),
			_x( 'May', 'month after a day number', 'onduty-cy' ),
			_x( 'June', 'month after a day number', 'onduty-cy' ),
			_x( 'July', 'month after a day number', 'onduty-cy' ),
			_x( 'August', 'month after a day number', 'onduty-cy' ),
			_x( 'September', 'month after a day number', 'onduty-cy' ),
			_x( 'October', 'month after a day number', 'onduty-cy' ),
			_x( 'November', 'month after a day number', 'onduty-cy' ),
			_x( 'December', 'month after a day number', 'onduty-cy' ),
		);
		/* translators: 1: weekday, 2: day of the month, 3: month. */
		return sprintf( __( '%1$s %2$d %3$s', 'onduty-cy' ), $days[ (int) gmdate( 'w', $t ) ], (int) gmdate( 'j', $t ), $mons[ (int) gmdate( 'n', $t ) - 1 ] );
	}

	/**
	 * District names.
	 *
	 * @return array
	 */
	private static function names() {
		return array(
			'nic' => __( 'Nicosia', 'onduty-cy' ),
			'lim' => __( 'Limassol', 'onduty-cy' ),
			'lar' => __( 'Larnaca', 'onduty-cy' ),
			'paf' => __( 'Paphos', 'onduty-cy' ),
			'fam' => __( 'Famagusta', 'onduty-cy' ),
		);
	}

	/**
	 * Phone in the local 2-3-3 grouping, e.g. 26 943 222.
	 *
	 * @param string $phone +357 number.
	 * @return string
	 */
	private static function phone( $phone ) {
		$n = preg_replace( '/^\+?357/', '', $phone );
		return preg_match( '/^\d{8}$/', $n ) ? substr( $n, 0, 2 ) . ' ' . substr( $n, 2, 3 ) . ' ' . substr( $n, 5 ) : $n;
	}

	/**
	 * The markup.
	 *
	 * @param string $district Code or 'all'.
	 * @param int    $offset   0 today, 1 tomorrow.
	 * @param int    $limit    Max per district, 0 for all.
	 * @param string $lang     Display language.
	 * @param string $title    Custom heading.
	 * @return string
	 */
	private static function box( $district, $offset, $limit, $lang, $title ) {
		$names = self::names();
		$key   = Onduty_Cy_Data::duty_day( $offset );
		$data  = Onduty_Cy_Data::get();
		$day   = $data['days'][ $key ] ?? null;
		$close = $data['walkInUntil'][ $key ] ?? Onduty_Cy_Data::season_close( $key );
		$pick  = static function ( $v ) use ( $lang ) {
			return 'el' === $lang ? ( $v['el'] ?? '' ) : ( ( $v['en'] ?? '' ) ? $v['en'] : ( $v['el'] ?? '' ) );
		};

		if ( '' === $title ) {
			$where = 'all' === $district ? __( 'Cyprus', 'onduty-cy' ) : $names[ $district ];
			/* translators: %s: district name, or "Cyprus". */
			$title = $offset ? sprintf( __( 'On-duty pharmacies tomorrow in %s', 'onduty-cy' ), $where ) : sprintf( __( 'On-duty pharmacies today in %s', 'onduty-cy' ), $where );
		}
		$date = self::date( $key );
		$dir  = in_array( $lang, array( 'he', 'ar' ), true ) ? 'rtl' : 'ltr';

		$out  = '<section class="onduty-cy" lang="' . esc_attr( $lang ) . '" dir="' . esc_attr( $dir ) . '">';
		$out .= '<h2 class="onduty-cy__title">' . esc_html( $title ) . '</h2>';
		$out .= '<p class="onduty-cy__meta"><span class="onduty-cy__date">' . esc_html( $date ) . '</span> ';
		/* translators: %s: closing time such as 22:00. */
		$out .= esc_html( sprintf( __( 'Open to everyone 08:00 to %s, then by phone until 08:00 for urgent prescriptions.', 'onduty-cy' ), $close ) ) . '</p>';

		if ( ! is_array( $day ) ) {
			$out .= '<p class="onduty-cy__empty">' . esc_html__( 'The rota for this day has not been published yet. Please check again later.', 'onduty-cy' ) . '</p>';
		} else {
			foreach ( ( 'all' === $district ? Onduty_Cy_Data::DISTRICTS : array( $district ) ) as $d ) {
				$list = $day[ $d ] ?? array();
				if ( $limit ) {
					$list = array_slice( $list, 0, $limit );
				}
				if ( 'all' === $district ) {
					$out .= '<h3 class="onduty-cy__district">' . esc_html( $names[ $d ] ) . '</h3>';
				}
				if ( ! $list ) {
					$out .= '<p class="onduty-cy__empty">' . esc_html__( 'No pharmacy is listed for this district on this day.', 'onduty-cy' ) . '</p>';
					continue;
				}
				$out .= '<ul class="onduty-cy__list">';
				foreach ( $list as $p ) {
					$name = $pick( $p['name'] );
					$out .= '<li class="onduty-cy__item"><p class="onduty-cy__name" dir="auto">' . esc_html( $name ) . '</p>';
					$addr = $pick( $p['address'] );
					if ( $addr ) {
						$out .= '<p class="onduty-cy__addr" dir="auto">' . esc_html( $addr ) . '</p>';
					}
					$mark = $pick( $p['landmark'] );
					if ( $mark ) {
						$out .= '<p class="onduty-cy__mark" dir="auto">' . esc_html( $mark ) . '</p>';
					}
					$out .= '<p class="onduty-cy__actions">';
					if ( $p['phone'] ) {
						/* translators: 1: pharmacy name. */
						$out .= '<a class="onduty-cy__call" href="' . esc_url( 'tel:' . $p['phone'] ) . '" aria-label="' . esc_attr( sprintf( __( 'Call %s', 'onduty-cy' ), $name ) ) . '"><span dir="ltr">' . esc_html( self::phone( $p['phone'] ) ) . '</span></a>';
					}
					if ( null !== $p['lat'] && null !== $p['lng'] ) {
						$out .= '<a class="onduty-cy__dir" href="' . esc_url( 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( $p['lat'] . ',' . $p['lng'] ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Directions', 'onduty-cy' ) . '</a>';
					}
					$out .= '</p></li>';
				}
				$out .= '</ul>';
			}
		}

		$out .= '<p class="onduty-cy__src">' . esc_html__( 'Data: Pharmaceutical Services, Ministry of Health, Cyprus (CC BY 4.0). Duty can change at short notice, so call before you go.', 'onduty-cy' );
		if ( Onduty_Cy_Settings::get()['credit'] ) {
			$page = self::PAGES[ $lang ];
			$slug = array(
				'el' => array( 'nic' => 'lefkosia', 'lim' => 'lemesos', 'lar' => 'larnaka', 'paf' => 'pafos', 'fam' => 'ammochostos' ),
				'ru' => array( 'nic' => 'nikosiya', 'lim' => 'limassol', 'lar' => 'larnaka', 'paf' => 'pafos', 'fam' => 'famagusta' ),
				'uk' => array( 'nic' => 'nikosiia', 'lim' => 'limasol', 'lar' => 'larnaka', 'paf' => 'pafos', 'fam' => 'famahusta' ),
				'pl' => array( 'nic' => 'nikozja', 'lim' => 'limassol', 'lar' => 'larnaka', 'paf' => 'pafos', 'fam' => 'famagusta' ),
				'en' => array( 'nic' => 'nicosia', 'lim' => 'limassol', 'lar' => 'larnaca', 'paf' => 'paphos', 'fam' => 'famagusta' ),
			);
			$s    = $slug[ $lang ] ?? $slug['en'];
			$url  = 'https://onduty.cy/' . ( 'all' === $district ? $page[0] : $page[1] . $s[ $district ] . '/' );
			$out .= ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Map and full list on onduty.cy', 'onduty-cy' ) . '</a>';
		}
		$out .= '</p></section>';
		return $out;
	}
}
