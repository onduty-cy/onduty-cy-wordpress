<?php
/**
 * Fetches and caches the public duty rota from onduty.cy.
 *
 * Only data comes from the service, never code: the plugin reads one JSON file
 * (https://onduty.cy/api/days.json, the Ministry of Health rota for the coming days),
 * keeps it for 30 minutes, and keeps the last good copy so a site never shows an
 * empty box when the service or the network is down.
 *
 * @package OndutyCy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Data access.
 */
final class Onduty_Cy_Data {

	const FEED         = 'https://onduty.cy/api/days.json';
	const TRANSIENT    = 'onduty_cy_days';
	const LAST_GOOD    = 'onduty_cy_last_good';
	const REFRESH_HOOK = 'onduty_cy_refresh';
	const TTL          = 30 * MINUTE_IN_SECONDS;
	const DISTRICTS    = array( 'nic', 'lim', 'lar', 'paf', 'fam' );

	/**
	 * The feed, from cache when fresh. Never blocks a page twice in a row:
	 * when the cache has expired but a last good copy exists, that copy is used
	 * and a background refresh is queued.
	 *
	 * @return array|null Decoded feed or null when nothing has ever been fetched.
	 */
	public static function get() {
		$cached = get_transient( self::TRANSIENT );
		if ( is_array( $cached ) ) {
			return $cached;
		}
		$last = get_option( self::LAST_GOOD );
		if ( is_array( $last ) && ! empty( $last['days'] ) ) {
			if ( ! wp_next_scheduled( self::REFRESH_HOOK ) ) {
				wp_schedule_single_event( time(), self::REFRESH_HOOK );
			}
			// Use the saved copy only while it still covers the current duty day.
			if ( isset( $last['days'][ self::duty_day() ] ) ) {
				return $last;
			}
		}
		return self::refresh();
	}

	/**
	 * Downloads the feed now.
	 *
	 * @return array|null
	 */
	public static function refresh() {
		$response = wp_remote_get(
			self::FEED,
			array(
				'timeout'    => 8,
				'user-agent' => 'onduty-cy-wordpress/' . ONDUTY_CY_VERSION . '; ' . home_url( '/' ),
			)
		);
		$data = null;
		if ( ! is_wp_error( $response ) && 200 === (int) wp_remote_retrieve_response_code( $response ) ) {
			$data = self::validate( json_decode( wp_remote_retrieve_body( $response ), true ) );
		}
		if ( $data ) {
			set_transient( self::TRANSIENT, $data, self::TTL );
			update_option( self::LAST_GOOD, $data, false );
			return $data;
		}
		// Try again in five minutes rather than on every page view.
		$last = get_option( self::LAST_GOOD );
		set_transient( self::TRANSIENT, is_array( $last ) ? $last : array( 'days' => array() ), 5 * MINUTE_IN_SECONDS );
		return is_array( $last ) ? $last : null;
	}

	/**
	 * Keeps only well-formed entries.
	 *
	 * @param mixed $raw Decoded JSON.
	 * @return array|null
	 */
	private static function validate( $raw ) {
		if ( ! is_array( $raw ) || empty( $raw['days'] ) || ! is_array( $raw['days'] ) ) {
			return null;
		}
		$out = array(
			'generatedAt' => isset( $raw['generatedAt'] ) ? (string) $raw['generatedAt'] : '',
			'walkInUntil' => array(),
			'days'        => array(),
		);
		foreach ( $raw['days'] as $date => $districts ) {
			if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $date ) || ! is_array( $districts ) ) {
				continue;
			}
			$day = array();
			foreach ( self::DISTRICTS as $d ) {
				$list = isset( $districts[ $d ]['pharmacies'] ) && is_array( $districts[ $d ]['pharmacies'] ) ? $districts[ $d ]['pharmacies'] : array();
				$day[ $d ] = array();
				foreach ( $list as $p ) {
					if ( empty( $p['name']['el'] ) ) {
						continue;
					}
					$day[ $d ][] = array(
						'name'     => array( 'el' => (string) $p['name']['el'], 'en' => (string) ( $p['name']['en'] ?? $p['name']['el'] ) ),
						'address'  => array( 'el' => (string) ( $p['address']['el'] ?? '' ), 'en' => (string) ( $p['address']['en'] ?? ( $p['address']['el'] ?? '' ) ) ),
						'landmark' => array( 'el' => (string) ( $p['landmark']['el'] ?? '' ), 'en' => (string) ( $p['landmark']['en'] ?? '' ) ),
						'phone'    => preg_replace( '/[^0-9+]/', '', (string) ( $p['phone'] ?? '' ) ),
						'lat'      => isset( $p['lat'] ) && is_numeric( $p['lat'] ) ? (float) $p['lat'] : null,
						'lng'      => isset( $p['lng'] ) && is_numeric( $p['lng'] ) ? (float) $p['lng'] : null,
					);
				}
			}
			$out['days'][ $date ] = $day;
			$close = isset( $raw['walkInUntil'][ $date ] ) ? (string) $raw['walkInUntil'][ $date ] : '';
			$out['walkInUntil'][ $date ] = preg_match( '/^\d{2}:\d{2}$/', $close ) ? $close : self::season_close( $date );
		}
		return $out['days'] ? $out : null;
	}

	/**
	 * Current time in Cyprus.
	 *
	 * @return DateTimeImmutable
	 */
	public static function now() {
		return new DateTimeImmutable( 'now', new DateTimeZone( 'Asia/Nicosia' ) );
	}

	/**
	 * The duty day running now: it starts at 08:00 and ends at 08:00 the next morning.
	 *
	 * @param int $offset 0 for today, 1 for tomorrow.
	 * @return string Y-m-d
	 */
	public static function duty_day( $offset = 0 ) {
		$now  = self::now();
		$base = (int) $now->format( 'G' ) < 8 ? $now->modify( '-1 day' ) : $now;
		return $base->modify( '+' . (int) $offset . ' day' )->format( 'Y-m-d' );
	}

	/**
	 * Legal walk-in hours (Κ.Δ.Π. 210/2022): until 23:00 from 1 May to 30 September, otherwise 22:00.
	 *
	 * @param string $date Y-m-d.
	 * @return string
	 */
	public static function season_close( $date ) {
		$m = (int) substr( $date, 5, 2 );
		return ( $m >= 5 && $m <= 9 ) ? '23:00' : '22:00';
	}
}
