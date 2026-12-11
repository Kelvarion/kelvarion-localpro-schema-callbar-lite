<?php
/**
 * Settings screen, built on the WordPress Settings API.
 *
 * @package Kelvarion_LocalPro_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings screen for the plugin.
 */
class KLSLite_Admin {

	const PAGE  = 'kelvarion-localpro-schema-callbar-lite';
	const GROUP = 'klslite_group';

	/**
	 * Attach to WordPress.
	 *
	 * @return void
	 */
	public static function register_hooks() {
		add_action( 'admin_menu', array( __CLASS__, 'add_page' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( KLSLITE_FILE ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Add Settings > LocalPro Lite.
	 *
	 * @return void
	 */
	public static function add_page() {
		add_options_page(
			__( 'LocalPro Schema & Callbar Lite', 'kelvarion-localpro-schema-callbar-lite' ),
			__( 'LocalPro Lite', 'kelvarion-localpro-schema-callbar-lite' ),
			'manage_options',
			self::PAGE,
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * Add a Settings link on the Plugins screen.
	 *
	 * @param string[] $links Action links.
	 * @return string[]
	 */
	public static function action_links( $links ) {
		array_unshift(
			$links,
			sprintf(
				'<a href="%s">%s</a>',
				esc_url( admin_url( 'options-general.php?page=' . self::PAGE ) ),
				esc_html__( 'Settings', 'kelvarion-localpro-schema-callbar-lite' )
			)
		);
		return $links;
	}

	/**
	 * Register the option, sections and fields.
	 *
	 * @return void
	 */
	public static function register() {
		register_setting(
			self::GROUP,
			KLSLITE_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( 'KLSLite_Settings', 'sanitize' ),
			)
		);

		add_settings_section( 'klslite_business', __( 'Your business', 'kelvarion-localpro-schema-callbar-lite' ), '__return_false', self::PAGE );
		add_settings_section( 'klslite_button', __( 'Call button', 'kelvarion-localpro-schema-callbar-lite' ), '__return_false', self::PAGE );

		$fields = array(
			'enable_schema'    => array( __( 'Structured data', 'kelvarion-localpro-schema-callbar-lite' ), 'checkbox', 'klslite_business', __( 'Add LocalBusiness data to my pages. Turn this off if another plugin already does.', 'kelvarion-localpro-schema-callbar-lite' ) ),
			'trade_type'       => array( __( 'Business type', 'kelvarion-localpro-schema-callbar-lite' ), 'type', 'klslite_business', '' ),
			'business_name'    => array( __( 'Business name', 'kelvarion-localpro-schema-callbar-lite' ), 'text', 'klslite_business', __( 'Leave empty to use the site title.', 'kelvarion-localpro-schema-callbar-lite' ) ),
			'phone'            => array( __( 'Phone number', 'kelvarion-localpro-schema-callbar-lite' ), 'tel', 'klslite_business', __( 'Also used by the call button.', 'kelvarion-localpro-schema-callbar-lite' ) ),
			'email'            => array( __( 'Public email', 'kelvarion-localpro-schema-callbar-lite' ), 'email', 'klslite_business', '' ),
			'street_address'   => array( __( 'Street address', 'kelvarion-localpro-schema-callbar-lite' ), 'text', 'klslite_business', __( 'Leave the address empty if customers do not visit you.', 'kelvarion-localpro-schema-callbar-lite' ) ),
			'address_locality' => array( __( 'City', 'kelvarion-localpro-schema-callbar-lite' ), 'text', 'klslite_business', '' ),
			'address_region'   => array( __( 'State or region', 'kelvarion-localpro-schema-callbar-lite' ), 'text', 'klslite_business', '' ),
			'postal_code'      => array( __( 'Postal code', 'kelvarion-localpro-schema-callbar-lite' ), 'text', 'klslite_business', '' ),
			'address_country'  => array( __( 'Country code', 'kelvarion-localpro-schema-callbar-lite' ), 'text', 'klslite_business', __( 'Two letters, for example US or GB.', 'kelvarion-localpro-schema-callbar-lite' ) ),
			'website_url'      => array( __( 'Website address', 'kelvarion-localpro-schema-callbar-lite' ), 'url', 'klslite_business', __( 'Leave empty to use this site.', 'kelvarion-localpro-schema-callbar-lite' ) ),
			'logo_url'         => array( __( 'Logo or photo address', 'kelvarion-localpro-schema-callbar-lite' ), 'url', 'klslite_business', '' ),
			'price_range'      => array( __( 'Price range', 'kelvarion-localpro-schema-callbar-lite' ), 'price', 'klslite_business', '' ),
			'enable_callbar'   => array( __( 'Show on phones', 'kelvarion-localpro-schema-callbar-lite' ), 'checkbox', 'klslite_button', __( 'Show a call button fixed to the bottom of the screen.', 'kelvarion-localpro-schema-callbar-lite' ) ),
			'call_label'       => array( __( 'Button text', 'kelvarion-localpro-schema-callbar-lite' ), 'text', 'klslite_button', __( 'Leave empty for "Call now".', 'kelvarion-localpro-schema-callbar-lite' ) ),
		);

		foreach ( $fields as $key => $field ) {
			list( $label, $kind, $section, $help ) = $field;

			$args = array(
				'key'  => $key,
				'kind' => $kind,
				'help' => $help,
			);
			if ( 'checkbox' !== $kind ) {
				$args['label_for'] = 'klslite-' . $key;
			}
			add_settings_field( $key, $label, array( __CLASS__, 'field' ), self::PAGE, $section, $args );
		}
	}

	/**
	 * Print one field.
	 *
	 * @param array<string, string> $args Field key, kind and help text.
	 * @return void
	 */
	public static function field( $args ) {
		$value = KLSLite_Settings::get()[ $args['key'] ];
		$id    = 'klslite-' . $args['key'];
		$name  = KLSLITE_OPTION . '[' . $args['key'] . ']';

		if ( 'checkbox' === $args['kind'] ) {
			printf(
				'<label><input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s> %4$s</label>',
				esc_attr( $id ),
				esc_attr( $name ),
				checked( ! empty( $value ), true, false ),
				esc_html( $args['help'] )
			);
			return;
		}

		if ( 'type' === $args['kind'] || 'price' === $args['kind'] ) {
			$options = 'type' === $args['kind']
				? KLSLite_Settings::types()
				: array(
					''     => __( 'Not specified', 'kelvarion-localpro-schema-callbar-lite' ),
					'$'    => '$',
					'$$'   => '$$',
					'$$$'  => '$$$',
					'$$$$' => '$$$$',
				);
			printf( '<select id="%1$s" name="%2$s">', esc_attr( $id ), esc_attr( $name ) );
			foreach ( $options as $option => $label ) {
				printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $option ), selected( $value, $option, false ), esc_html( $label ) );
			}
			echo '</select>';
		} else {
			printf(
				'<input type="%1$s" id="%2$s" name="%3$s" value="%4$s" class="regular-text">',
				esc_attr( $args['kind'] ),
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value )
			);
		}

		if ( '' !== $args['help'] ) {
			printf( '<p class="description">%s</p>', esc_html( $args['help'] ) );
		}
	}

	/**
	 * Print the settings screen.
	 *
	 * @return void
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to open this page.', 'kelvarion-localpro-schema-callbar-lite' ) );
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<?php if ( KLSLite_Settings::pro_is_active() ) : ?>
				<div class="notice notice-info inline"><p>
					<?php esc_html_e( 'The Pro plugin is active, so this Lite plugin prints nothing on your site. You can deactivate Lite.', 'kelvarion-localpro-schema-callbar-lite' ); ?>
				</p></div>
			<?php endif; ?>
			<p><?php esc_html_e( 'Nothing is added to your site until you enter a business name, phone number or address.', 'kelvarion-localpro-schema-callbar-lite' ); ?></p>
			<form action="options.php" method="post">
				<?php
				settings_fields( self::GROUP );
				do_settings_sections( self::PAGE );
				submit_button();
				?>
			</form>
			<hr>
			<p>
				<?php esc_html_e( 'Need opening hours, service areas, a second button or your own colors? Those are in the paid Pro plugin.', 'kelvarion-localpro-schema-callbar-lite' ); ?>
				<a href="<?php echo esc_url( 'https://kelvarionworks.com/plugins/' ); ?>" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'About LocalPro Pro (opens kelvarionworks.com)', 'kelvarion-localpro-schema-callbar-lite' ); ?>
				</a>
			</p>
		</div>
		<?php
	}
}
