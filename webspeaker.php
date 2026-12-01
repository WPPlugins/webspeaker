<?php
/**
 * Plugin Name: WebSpeaker
 * Description: Give visitors multilingual AI answers based on your website content.
 * Version: 1.0.0
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * Author: WebSpeaker
 * Author URI: https://webspeaker.pro/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: webspeaker
 */

namespace WebSpeaker;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const OPTION = 'webspeaker_widget';
const SCRIPT = 'webspeaker-widget';
const VERSION = '1.0.0';
// The widget renders its search bar into the element with this id.
const SEARCH_CONTAINER_ID = 'webspeaker-navbar-container';

/** Adds the WebSpeaker page under Settings. */
function add_settings_page() {
	add_options_page( 'WebSpeaker', 'WebSpeaker', 'manage_options', 'webspeaker', __NAMESPACE__ . '\\render_settings_page' );
}
add_action( 'admin_menu', __NAMESPACE__ . '\\add_settings_page' );

/** Registers the widget settings and their validation. */
function register_settings() {
	register_setting(
		OPTION,
		OPTION,
		array(
			'type'              => 'array',
			'default'           => array( 'key' => '', 'enabled' => false ),
			'sanitize_callback' => __NAMESPACE__ . '\\sanitize_settings',
		)
	);
}
add_action( 'admin_init', __NAMESPACE__ . '\\register_settings' );

/** Validates the key issued by WebSpeaker and prevents enabling an unconfigured widget. */
function sanitize_settings( $input ) {
	$submitted_key = $input['key'] ?? '';
	$key           = is_string( $submitted_key ) ? trim( $submitted_key ) : '';
	$enabled       = ! empty( $input['enabled'] );

	if ( ! is_string( $submitted_key ) || ( '' !== $key && ! preg_match( '/\A[A-Za-z0-9]{10}\z/', $key ) ) || ( $enabled && '' === $key ) ) {
		add_settings_error(
			OPTION,
			'webspeaker_invalid_key',
			__( 'Enter the 10-character widget key from your WebSpeaker project before enabling the widget.', 'webspeaker' )
		);
		return get_option( OPTION, array( 'key' => '', 'enabled' => false ) );
	}

	return array( 'key' => $key, 'enabled' => $enabled );
}

/** Prints a link to a WebSpeaker page that opens in a new tab, announced to screen readers. */
function external_link( $url, $label ) {
	printf(
		'<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s<span class="screen-reader-text"> %3$s</span></a>',
		esc_url( $url ),
		esc_html( $label ),
		esc_html__( '(opens in a new tab)', 'webspeaker' )
	);
}

/** Adds a Settings link next to Deactivate in the plugin list. */
function add_settings_link( $links ) {
	$settings = sprintf(
		'<a href="%s">%s</a>',
		esc_url( admin_url( 'options-general.php?page=webspeaker' ) ),
		esc_html__( 'Settings', 'webspeaker' )
	);
	array_unshift( $links, $settings );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), __NAMESPACE__ . '\\add_settings_link' );

/** Renders the integration settings for a site administrator. */
function render_settings_page() {
	$settings = get_option( OPTION, array( 'key' => '', 'enabled' => false ) );
	?>
	<div class="wrap">
		<h1>WebSpeaker</h1>
		<p><?php esc_html_e( 'Test answers from your content in the WebSpeaker portal before showing the widget to visitors.', 'webspeaker' ); ?></p>
		<p>
			<?php external_link( 'https://portal.webspeaker.pro/', __( 'Open the WebSpeaker portal', 'webspeaker' ) ); ?>
			&middot;
			<?php external_link( 'https://webspeaker.pro/privacy-policy', __( 'Privacy policy', 'webspeaker' ) ); ?>
			&middot;
			<?php external_link( 'https://webspeaker.pro/terms-conditions', __( 'Terms of use', 'webspeaker' ) ); ?>
		</p>
		<form method="post" action="options.php">
			<?php settings_fields( OPTION ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="webspeaker-widget-key"><?php esc_html_e( 'Widget key', 'webspeaker' ); ?></label></th>
					<td>
						<input id="webspeaker-widget-key" name="webspeaker_widget[key]" value="<?php echo esc_attr( $settings['key'] ); ?>" type="text" class="regular-text" autocomplete="off" aria-describedby="webspeaker-widget-key-help">
						<p id="webspeaker-widget-key-help" class="description"><?php esc_html_e( 'Copy the key from your project’s widget integration settings. Do not paste the script tag.', 'webspeaker' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Display', 'webspeaker' ); ?></th>
					<td>
						<label><input name="webspeaker_widget[enabled]" type="checkbox" value="1" <?php checked( $settings['enabled'] ); ?>> <?php esc_html_e( 'Show the widget on the website', 'webspeaker' ); ?></label>
						<p class="description"><?php esc_html_e( 'Enabling the widget loads JavaScript from WebSpeaker and lets visitors send messages to the service. If your site already loads the widget through a theme or tag manager, remove that installation first.', 'webspeaker' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/** Enqueues the hosted widget only after the administrator enables it. */
function enqueue_widget() {
	$settings = get_option( OPTION );
	if ( empty( $settings['enabled'] ) || empty( $settings['key'] ) || is_preview() ) {
		return;
	}
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( ! is_post_publicly_viewable( $post ) || '' !== $post->post_password ) {
			return;
		}
	}

	wp_enqueue_script(
		SCRIPT,
		'https://chatbot.webspeaker.pro/widget-' . rawurlencode( $settings['key'] ) . '.js',
		array(),
		VERSION,
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_widget' );

/** Disables optional visitor statistics on the widget loaded by this plugin. */
function set_widget_attributes( $attributes ) {
	if ( SCRIPT . '-js' === ( $attributes['id'] ?? '' ) ) {
		$attributes['data-webspeaker-stats'] = 'off';
	}
	return $attributes;
}
add_filter( 'wp_script_attributes', __NAMESPACE__ . '\\set_widget_attributes' );

/** Returns the search bar container once per page, because the widget looks it up by id. */
function render_search_container( $wrapper_attributes = '' ) {
	static $rendered = false;
	$settings = get_option( OPTION );
	if ( $rendered || empty( $settings['enabled'] ) || empty( $settings['key'] ) ) {
		return '';
	}
	$rendered = true;
	return '<div id="' . esc_attr( SEARCH_CONTAINER_ID ) . '"' . ( '' === $wrapper_attributes ? '' : ' ' . $wrapper_attributes ) . '></div>';
}

/** Places the search bar where the [webspeaker_search] shortcode is used. */
function render_search_shortcode() {
	return render_search_container();
}
add_shortcode( 'webspeaker_search', __NAMESPACE__ . '\\render_search_shortcode' );

/** Places the search bar where the WebSpeaker Search block is used, for example in a header template. */
function render_search_block() {
	return render_search_container( get_block_wrapper_attributes() );
}

/** Registers the server-rendered WebSpeaker Search block. */
function register_search_block() {
	register_block_type( __DIR__ . '/blocks/search', array( 'render_callback' => __NAMESPACE__ . '\\render_search_block' ) );
}
add_action( 'init', __NAMESPACE__ . '\\register_search_block' );
