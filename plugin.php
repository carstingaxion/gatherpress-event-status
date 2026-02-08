<?php
/**
 * Plugin Name:       GatherPress Event Status
 * Description:       Display and manage event status for GatherPress with Schema.org compatibility.
 * Version:           0.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Requires Plugins:  gatherpress
 * Author:            carstenbach
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       gatherpress-event-status
 *
 * @package GatherpressEventStatus
 */


// Exit if accessed directly.
defined( 'ABSPATH' ) || exit; // @codeCoverageIgnore

// Constants.
define( 'GATHERPRESS_EVENT_STATUS_VERSION', current( get_file_data( __FILE__, array( 'Version' ), 'plugin' ) ) );
define( 'GATHERPRESS_EVENT_STATUS_CORE_PATH', __DIR__ );


/**
 * Adds the Gatherpress_Event_Status namespace to the autoloader.
 *
 * This function hooks into the 'gatherpress_autoloader' filter and adds the
 * Gatherpress_Event_Status namespace to the list of namespaces with its core path.
 *
 * @param array<string, string> $namespaces An associative array of namespaces and their paths.
 * @return array<string, string> Modified array of namespaces and their paths.
 */
function gatherpress_event_status_autoloader( array $namespaces ): array {
	$namespaces['Gatherpress_Event_Status'] = GATHERPRESS_EVENT_STATUS_CORE_PATH;

	return $namespaces;
}
add_filter( 'gatherpress_autoloader', 'gatherpress_event_status_autoloader' );

/**
 * Initialize the plugin.
 *
 * Bootstrap function that starts the plugin by initializing the main class.
 *
 * This function hooks into the 'plugins_loaded' action to ensure that
 * the instances are created once all plugins are loaded,
 * only if the GatherPress plugin is active.
 *
 * @since 0.1.0
 * @return void
 */
function gatherpress_event_status_setup(): void {
	if ( defined( 'GATHERPRESS_VERSION' ) ) {
		\Gatherpress_Event_Status\Setup::get_instance();
	}
}
add_action( 'plugins_loaded', 'gatherpress_event_status_setup' );



/**
 * Plugin activation hook.
 *
 * Runs when the plugin is activated, triggering setup tasks
 * such as registering the taxonomy and creating default terms.
 *
 * @since 0.1.0
 * @return void
 */
function gatherpress_event_status_activate(): void {
	if ( ! class_exists( '\Gatherpress_Event_Status\Setup' ) ) {
		require_once GATHERPRESS_EVENT_STATUS_CORE_PATH . '/includes/classes/class-setup.php';
	}
	$plugin = \Gatherpress_Event_Status\Setup::get_instance();
	$plugin->activate();
}

/**
 * Plugin deactivation hook.
 *
 * Runs when the plugin is deactivated, cleaning up all cached data.
 *
 * @since 0.1.0
 * @return void
 */
function gatherpress_event_status_deactivate(): void {
	// Silence.
}

/**
 * Plugin uninstall handler.
 *
 * Removes all plugin data when plugin is deleted via WordPress admin.
 *
 * @since 0.1.0
 * @return void
 */
function gatherpress_event_status_uninstall(): void {
	// Get all terms in the taxonomy.
	$terms = get_terms(
		array(
			'taxonomy'   => 'gatherpress_eventstatus',
			'hide_empty' => false,
			'fields'     => 'ids',
		)
	);
	
	if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
		foreach ( $terms as $term_id ) {
			wp_delete_term( $term_id, 'gatherpress_eventstatus' );
		}
	}
}

register_activation_hook( __FILE__, 'gatherpress_event_status_activate' );
register_deactivation_hook( __FILE__, 'gatherpress_event_status_deactivate' );
register_uninstall_hook( __FILE__, 'gatherpress_event_status_uninstall' );



if ( ! function_exists( 'gatherpress_get_event_status' ) ) {
	/**
	 * Get the event status as a Schema.org EventStatusType valid string.
	 *
	 * This convenience wrapper retrieves the first event status term for a given post
	 * and returns it in the Schema.org EventStatusType format (e.g., "EventScheduled").
	 * If no post_id is provided, it falls back to the global $post.
	 *
	 * The function transforms the term slug into CamelCase with a preceding "Event" prefix,
	 * supporting any custom status terms that follow the kebab-case naming convention.
	 *
	 * @since 0.1.0
	 *
	 * @param int|null $post_id Optional. The post ID to get the status for. Defaults to global $post.
	 *
	 * @return string The Schema.org EventStatusType string, or 'EventScheduled' as fallback.
	 */
	function gatherpress_get_event_status( ?int $post_id = null ): string {
		$post = get_post( $post_id );
		if ( ! $post instanceof WP_Post ) {
			return '';
		}

		// Verify this is a GatherPress event post.
		if ( 'gatherpress_event' !== $post->post_type ) {
			return '';
		}

		// Get the event status terms.
		$status_terms = get_the_terms( $post->ID, 'gatherpress_eventstatus' );

		// Return the first term's Schema.org value, or default to EventScheduled.
		if ( is_array( $status_terms ) && ! empty( $status_terms ) ) {
			$first_term = reset( $status_terms );
			if ( $first_term instanceof WP_Term ) {
				$slug = $first_term->slug;
			
				// Transform slug to CamelCase with "Event" prefix.
				// Examples: "scheduled" -> "EventScheduled", "moved-online" -> "EventMovedOnline"
				$camel_case = str_replace( ' ', '', ucwords( str_replace( '-', ' ', $slug ) ) );
				return 'Event' . $camel_case;
			}
		}

		return 'EventScheduled';
	}
}
