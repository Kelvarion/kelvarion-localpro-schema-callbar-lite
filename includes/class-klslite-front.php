<?php
/**
 * Front-end output: the JSON-LD tag and the call button.
 *
 * @package Kelvarion_LocalPro_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Front-end output for the plugin.
 */
class KLSLite_Front {

	/**
	 * Attach to WordPress.
	 *
	 * @return void
	 */
	public static function register_hooks() {
		add_action( 'wp_head', array( __CLASS__, 'print_schema' ), 20 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_style' ) );
		add_filter( 'body_class', array( __CLASS__, 'body_class' ) );
		add_action( 'wp_footer', array( __CLASS__, 'print_callbar' ), 95 );
	}

	/**
	 * LocalBusiness data, or an empty array until the owner has filled something in.
	 *
	 * @param array<string, mixed> $settings Plugin settings.
	 * @return array<string, mixed>
	 */
	public static function schema( $settings ) {
		$identifies = $settings['business_name'] . $settings['phone'] . $settings['street_address'] . $settings['address_locality'];
		$name       = '' !== $settings['business_name'] ? $settings['business_name'] : get_bloginfo( 'name' );

		if ( empty( $settings['enable_schema'] ) || '' === $identifies || '' === $name ) {
			return array();
		}

		$url  = '' !== $settings['website_url'] ? $settings['website_url'] : home_url( '/' );
		$data = array(
			'@context' => 'https://schema.org',
			'@type'    => $settings['trade_type'],
			'@id'      => trailingslashit( $url ) . '#localbusiness',
			'name'     => $name,
			'url'      => $url,
		);

		$simple = array(
			'image'      => 'logo_url',
			'telephone'  => 'phone',
			'email'      => 'email',
			'priceRange' => 'price_range',
		);
		foreach ( $simple as $property => $key ) {
			if ( '' !== $settings[ $key ] ) {
				$data[ $property ] = $settings[ $key ];
			}
		}

		$address = array_filter(
			array(
				'streetAddress'   => $settings['street_address'],
				'addressLocality' => $settings['address_locality'],
				'addressRegion'   => $settings['address_region'],
				'postalCode'      => $settings['postal_code'],
			),
			'strlen'
		);
		if ( $address ) {
			if ( '' !== $settings['address_country'] ) {
				$address['addressCountry'] = $settings['address_country'];
			}
			$data['address'] = array_merge( array( '@type' => 'PostalAddress' ), $address );
		}

		/**
		 * Filter the LocalBusiness data before it is printed.
		 *
		 * @param array<string, mixed> $data     Structured data.
		 * @param array<string, mixed> $settings Plugin settings.
		 */
		return apply_filters( 'klslite_schema', $data, $settings );
	}

	/**
	 * Print the JSON-LD tag in the head.
	 *
	 * @return void
	 */
	public static function print_schema() {
		if ( KLSLite_Settings::pro_is_active() ) {
			return;
		}

		$data = self::schema( KLSLite_Settings::get() );
		if ( ! $data ) {
			return;
		}

		// JSON_HEX_TAG keeps any typed "</script>" from closing the tag.
		$json = wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP );
		if ( $json ) {
			wp_print_inline_script_tag( $json, array( 'type' => 'application/ld+json' ) );
		}
	}

	/**
	 * The tel: link to show, or an empty string when there is no button.
	 *
	 * @return string
	 */
	private static function button_href() {
		$settings = KLSLite_Settings::get();
		if ( KLSLite_Settings::pro_is_active() || empty( $settings['enable_callbar'] ) ) {
			return '';
		}
		return KLSLite_Settings::tel_href( $settings['phone'] );
	}

	/**
	 * Load the stylesheet only when the button is shown.
	 *
	 * @return void
	 */
	public static function enqueue_style() {
		if ( '' !== self::button_href() ) {
			wp_enqueue_style( 'klslite-callbar', plugins_url( 'assets/css/callbar.css', KLSLITE_FILE ), array(), KLSLITE_VERSION );
		}
	}

	/**
	 * Mark pages that have the button so the footer is not covered.
	 *
	 * @param string[] $classes Body classes.
	 * @return string[]
	 */
	public static function body_class( $classes ) {
		if ( '' !== self::button_href() ) {
			$classes[] = 'klslite-has-callbar';
		}
		return $classes;
	}

	/**
	 * Print the call button.
	 *
	 * @return void
	 */
	public static function print_callbar() {
		$href = self::button_href();
		if ( '' === $href ) {
			return;
		}

		$label = KLSLite_Settings::get()['call_label'];
		if ( '' === $label ) {
			$label = __( 'Call now', 'kelvarion-localpro-schema-callbar-lite' );
		}
		?>
		<nav class="klslite-callbar" aria-label="<?php esc_attr_e( 'Call us', 'kelvarion-localpro-schema-callbar-lite' ); ?>">
			<a class="klslite-callbar__button" href="<?php echo esc_url( $href, array( 'tel' ) ); ?>">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
				<span><?php echo esc_html( $label ); ?></span>
			</a>
		</nav>
		<?php
	}
}
