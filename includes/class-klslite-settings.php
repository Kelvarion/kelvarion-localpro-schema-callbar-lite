<?php
/**
 * Settings, allowed values and sanitizing.
 *
 * @package Kelvarion_LocalPro_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings access for the plugin.
 */
class KLSLite_Settings {

	/**
	 * Text fields and their maximum length.
	 *
	 * @var array<string, int>
	 */
	const TEXT_FIELDS = array(
		'business_name'    => 160,
		'street_address'   => 160,
		'address_locality' => 100,
		'address_region'   => 60,
		'postal_code'      => 24,
		'call_label'       => 40,
	);

	/**
	 * Schema.org business types.
	 *
	 * @return array<string, string>
	 */
	public static function types() {
		return array(
			'LocalBusiness'               => __( 'General local business', 'kelvarion-localpro-schema-callbar-lite' ),
			'HVACBusiness'                => __( 'Heating and air conditioning', 'kelvarion-localpro-schema-callbar-lite' ),
			'Plumber'                     => __( 'Plumbing', 'kelvarion-localpro-schema-callbar-lite' ),
			'RoofingContractor'           => __( 'Roofing', 'kelvarion-localpro-schema-callbar-lite' ),
			'Electrician'                 => __( 'Electrical', 'kelvarion-localpro-schema-callbar-lite' ),
			'HousePainter'                => __( 'Painting', 'kelvarion-localpro-schema-callbar-lite' ),
			'GeneralContractor'           => __( 'General contractor or remodeling', 'kelvarion-localpro-schema-callbar-lite' ),
			'HomeAndConstructionBusiness' => __( 'Landscaping, tree care or home services', 'kelvarion-localpro-schema-callbar-lite' ),
			'Locksmith'                   => __( 'Locksmith', 'kelvarion-localpro-schema-callbar-lite' ),
			'MovingCompany'               => __( 'Moving and storage', 'kelvarion-localpro-schema-callbar-lite' ),
			'AutoRepair'                  => __( 'Auto repair or detailing', 'kelvarion-localpro-schema-callbar-lite' ),
			'DryCleaningOrLaundry'        => __( 'Cleaning or laundry', 'kelvarion-localpro-schema-callbar-lite' ),
			'LegalService'                => __( 'Legal services', 'kelvarion-localpro-schema-callbar-lite' ),
			'MedicalBusiness'             => __( 'Medical or dental practice', 'kelvarion-localpro-schema-callbar-lite' ),
		);
	}

	/**
	 * Default values.
	 *
	 * @return array<string, mixed>
	 */
	public static function defaults() {
		return array(
			'enable_schema'    => true,
			'trade_type'       => 'LocalBusiness',
			'business_name'    => '',
			'phone'            => '',
			'email'            => '',
			'website_url'      => '',
			'logo_url'         => '',
			'price_range'      => '',
			'street_address'   => '',
			'address_locality' => '',
			'address_region'   => '',
			'postal_code'      => '',
			'address_country'  => '',
			'enable_callbar'   => true,
			'call_label'       => '',
		);
	}

	/**
	 * Saved settings on top of the defaults.
	 *
	 * @return array<string, mixed>
	 */
	public static function get() {
		$saved = get_option( KLSLITE_OPTION, array() );
		return array_merge( self::defaults(), is_array( $saved ) ? $saved : array() );
	}

	/**
	 * Sanitize the settings form. The Settings API has already removed slashes.
	 *
	 * @param mixed $input Submitted values.
	 * @return array<string, mixed>
	 */
	public static function sanitize( $input ) {
		$input = is_array( $input ) ? $input : array();
		$clean = self::defaults();

		foreach ( self::TEXT_FIELDS as $key => $max ) {
			$value         = isset( $input[ $key ] ) ? sanitize_text_field( (string) $input[ $key ] ) : '';
			$clean[ $key ] = trim( mb_substr( $value, 0, $max ) );
		}

		$type                = isset( $input['trade_type'] ) ? sanitize_text_field( (string) $input['trade_type'] ) : '';
		$clean['trade_type'] = array_key_exists( $type, self::types() ) ? $type : 'LocalBusiness';

		$price                = isset( $input['price_range'] ) ? sanitize_text_field( (string) $input['price_range'] ) : '';
		$clean['price_range'] = in_array( $price, array( '$', '$$', '$$$', '$$$$' ), true ) ? $price : '';

		$phone          = isset( $input['phone'] ) ? sanitize_text_field( (string) $input['phone'] ) : '';
		$phone          = (string) preg_replace( '/[^0-9+\-().\s]/', '', $phone );
		$clean['phone'] = trim( substr( $phone, 0, 32 ) );

		$country                  = isset( $input['address_country'] ) ? strtoupper( sanitize_text_field( (string) $input['address_country'] ) ) : '';
		$clean['address_country'] = preg_match( '/^[A-Z]{2}$/', $country ) ? $country : '';

		$clean['email'] = isset( $input['email'] ) ? sanitize_email( (string) $input['email'] ) : '';

		foreach ( array( 'website_url', 'logo_url' ) as $key ) {
			$url           = isset( $input[ $key ] ) ? esc_url_raw( trim( (string) $input[ $key ] ), array( 'http', 'https' ) ) : '';
			$clean[ $key ] = preg_match( '#^https?://#i', $url ) ? $url : '';
		}

		$clean['enable_schema']  = ! empty( $input['enable_schema'] );
		$clean['enable_callbar'] = ! empty( $input['enable_callbar'] );

		return $clean;
	}

	/**
	 * The tel: link for a phone number, or an empty string without digits.
	 *
	 * @param string $phone Phone number as typed.
	 * @return string
	 */
	public static function tel_href( $phone ) {
		$digits = (string) preg_replace( '/[^0-9]/', '', $phone );
		if ( '' === $digits ) {
			return '';
		}
		return 'tel:' . ( 0 === strpos( trim( $phone ), '+' ) ? '+' : '' ) . $digits;
	}

	/**
	 * Whether another copy of this feature (the Pro plugin) is running.
	 *
	 * @return bool
	 */
	public static function pro_is_active() {
		return defined( 'KLS_VERSION' );
	}
}
