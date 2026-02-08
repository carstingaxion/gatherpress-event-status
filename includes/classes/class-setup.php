<?php
/**
 * Main plugin controller that manages the event status taxonomy system.
 *
 * @package GatherpressEventStatus
 */

declare(strict_types=1);

namespace Gatherpress_Event_Status;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit; // @codeCoverageIgnore

/**
 * Main plugin class implementing singleton pattern.
 *
 * Handles taxonomy registration, default term creation, and block registration
 * for the GatherPress Event Status functionality.
 *
 * @since 0.1.0
 */
class Setup {

	/**
	 * Single instance of the class.
	 *
	 * @since 0.1.0
	 * @var Setup|null
	 */
	private static ?Setup $instance = null;

	/**
	 * Taxonomy slug for event status.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const TAXONOMY_SLUG = 'gatherpress_eventstatus';

	/**
	 * Post type slug for GatherPress events.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const POST_TYPE_SLUG = 'gatherpress_event';

	/**
	 * Get singleton instance.
	 *
	 * Ensures only one instance of the plugin class is loaded or can be loaded.
	 *
	 * @since 0.1.0
	 *
	 * @return Setup Single instance of the class.
	 */
	public static function get_instance(): Setup {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 *
	 * Private constructor to prevent direct instantiation.
	 * Initializes all hooks and registers the taxonomy.
	 *
	 * @since 0.1.0
	 */
	private function __construct() {
		
		add_action( 'registered_post_type_gatherpress_event', array( $this, 'register_taxonomy' ) );
		add_action( 'init', array( $this, 'register_block' ) );
		add_filter( 'render_block', array( $this, 'modify_event_date_block' ), 10, 2 );
		// add_filter( 'wp_insert_post_data', array( $this, 'handle_event_status_automation' ), 10, 2 );
	}

	/**
	 * Prevent cloning of the instance.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	private function __clone(): void {}

	/**
	 * Prevent unserializing of the instance.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 * @throws Exception When attempting to unserialize.
	 */
	public function __wakeup(): void {
		throw new Exception( 'Cannot unserialize singleton' );
	}

	/**
	 * Register the event status taxonomy.
	 *
	 * Creates a hierarchical taxonomy for event statuses, fully integrated
	 * with the block editor and REST API. The taxonomy is registered on the
	 * gatherpress_event post type with a default term set to "scheduled".
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public function register_taxonomy(): void {
		$labels = array(
			'name'                       => _x( 'Event Statuses', 'taxonomy general name', 'gatherpress-event-status' ),
			'singular_name'              => _x( 'Event Status', 'taxonomy singular name', 'gatherpress-event-status' ),
			'search_items'               => __( 'Search Event Statuses', 'gatherpress-event-status' ),
			'popular_items'              => __( 'Popular Event Statuses', 'gatherpress-event-status' ),
			'all_items'                  => __( 'All Event Statuses', 'gatherpress-event-status' ),
			'parent_item'                => __( 'Parent Event Status', 'gatherpress-event-status' ),
			'parent_item_colon'          => __( 'Parent Event Status:', 'gatherpress-event-status' ),
			'edit_item'                  => __( 'Edit Event Status', 'gatherpress-event-status' ),
			'update_item'                => __( 'Update Event Status', 'gatherpress-event-status' ),
			'add_new_item'               => __( 'Add New Event Status', 'gatherpress-event-status' ),
			'new_item_name'              => __( 'New Event Status Name', 'gatherpress-event-status' ),
			'separate_items_with_commas' => __( 'Separate event statuses with commas', 'gatherpress-event-status' ),
			'add_or_remove_items'        => __( 'Add or remove event statuses', 'gatherpress-event-status' ),
			'choose_from_most_used'      => __( 'Choose from the most used event statuses', 'gatherpress-event-status' ),
			'not_found'                  => __( 'No event statuses found.', 'gatherpress-event-status' ),
			'menu_name'                  => __( 'Event Statuses', 'gatherpress-event-status' ),
			'back_to_items'              => __( '← Back to Event Statuses', 'gatherpress-event-status' ),
		);

		$wp_term_query_args            = array();
		$wp_term_query_args['orderby'] = 'id';
		$wp_term_query_args['order']   = 'ASC';

		$args = array(
			'hierarchical'       => true,
			'labels'             => $labels,
			'show_ui'            => true,
			'show_admin_column'  => true,
			'show_in_rest'       => true,
			'query_var'          => true,
			'rewrite'            => false,
			'show_in_quick_edit' => true,
			'meta_box_cb'        => null,
			'public'             => true,
			'publicly_queryable' => false,
			'default_term'       => array(
				'name'        => __( 'Scheduled', 'gatherpress-event-status' ),
				'description' => __( 'The event is scheduled and taking place as planned.', 'gatherpress-event-status' ),
				'slug'        => 'scheduled',
			),
			'sort'               => true,
			'args'               => $wp_term_query_args,
		);

		\register_taxonomy( self::TAXONOMY_SLUG, array( self::POST_TYPE_SLUG ), $args );
	}

	/**
	 * Register the block.
	 *
	 * Registers the block type using the metadata loaded from block.json.
	 * Behind the scenes, this also registers all assets so they can be enqueued
	 * through the block editor in the corresponding context.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public function register_block(): void {
		register_block_type( GATHERPRESS_EVENT_STATUS_CORE_PATH . '/build/' );
		
		// Register block style variations
		register_block_style(
			'gatherpress/event-status',
			array(
				'name'         => 'comprehensive',
				'label'        => __( 'Comprehensive', 'telex-gatherpress-status' ),
				'is_default'   => false,
			)
		);
		
		register_block_style(
			'gatherpress/event-status',
			array(
				'name'         => 'badge',
				'label'        => __( 'Badge', 'telex-gatherpress-status' ),
				'is_default'   => false,
			)
		);
		
		register_block_style(
			'gatherpress/event-status',
			array(
				'name'         => 'overlay',
				'label'        => __( 'Overlay', 'telex-gatherpress-status' ),
				'is_default'   => false,
			)
		);
	}


	/**
	 * Modify the GatherPress event-date block output for postponed events.
	 *
	 * Uses WP_HTML_Tag_Processor to verify the block structure, then works
	 * with the string directly to wrap the event date content in strikethrough
	 * tags (<s>) when the event has a "postponed" status.
	 *
	 * @since 0.1.0
	 *
	 * @param string $block_content The block content.
	 * @param array  $block         The full block, including name and attributes.
	 *
	 * @return string Modified block content.
	 */
	public function modify_event_date_block( string $block_content, array $block ): string {
		// Only process gatherpress/event-date blocks.
		if ( 'gatherpress/event-date' !== $block['blockName'] ) {
			return $block_content;
		}

		// Get the post ID from block context or global post.
		$post_id = isset( $block['context']['postId'] ) ? (int) $block['context']['postId'] : get_the_ID();

		if ( ! $post_id ) {
			return $block_content;
		}

		// Verify this is a GatherPress event post.
		$post_type = get_post_type( $post_id );
		if ( 'gatherpress_event' !== $post_type ) {
			return $block_content;
		}

		// Check if the event has a "postponed" status.
		if ( ! has_term( 'postponed', self::TAXONOMY_SLUG, $post_id ) ) {
			return $block_content;
		}

		// Bail if content is empty.
		if ( empty( $block_content ) ) {
			return $block_content;
		}

		// Use WP_HTML_Tag_Processor to verify structure.
		$processor = new \WP_HTML_Tag_Processor( $block_content );

		// Find the wrapper div with the event-date class to verify structure.
		if ( ! $processor->next_tag(
			array(
				'tag_name'   => 'div',
				'class_name' => 'wp-block-gatherpress-event-date',
			) 
		) ) {
			return $block_content;
		}

		// Work with the string directly to wrap content in <s> tags.
		// Find the opening div tag and extract everything between opening and closing tags.
		$pattern = '/<div([^>]*class="[^"]*wp-block-gatherpress-event-date[^"]*"[^>]*)>(.*?)<\/div>/is';
		
		if ( preg_match( $pattern, $block_content, $matches ) ) {
			$div_attributes = $matches[1];
			$inner_content  = $matches[2];
			
			// Only wrap if not already wrapped in <s> tags.
			if ( strpos( $inner_content, '<s>' ) === false ) {
				$modified_inner = '<s>' . $inner_content . '</s>';
				$block_content  = '<div' . $div_attributes . '>' . $modified_inner . '</div>';
			}
		}

		return $block_content;
	}


	/**
	 * Handle automatic event status updates on post data.
	 *
	 * Intercepts post data before it's saved and modifies the taxonomy terms
	 * directly in the data array when certain conditions are met (venue change
	 * to online or date/time modifications).
	 *
	 * @since 0.1.0
	 *
	 * @param array $data    An array of slashed, sanitized, and processed post data.
	 * @param array $postarr An array of sanitized (and slashed) but otherwise unmodified post data.
	 *
	 * @return array Modified post data array.
	 */
	public function handle_event_status_automation( array $data, array $postarr ): array {
		// Only run on GatherPress event post type.
		if ( ! isset( $data['post_type'] ) || self::POST_TYPE_SLUG !== $data['post_type'] ) {
			return $data;
		}

		// Only run on updates, not new posts.
		if ( empty( $postarr['ID'] ) ) {
			return $data;
		}

		$post_id = (int) $postarr['ID'];

		// Skip if this is an autosave or revision.
		if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
			return $data;
		}

		// Skip if user doesn't have permission to edit.
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return $data;
		}

		/**
		 * Filter whether to enable automatic status detection.
		 *
		 * @since 0.1.0
		 *
		 * @param bool $enable Whether to enable automatic status updates.
		 * @param int  $post_id The post ID.
		 */
		$enable_automation = apply_filters( 'gatherpress_eventstatus_enable_automation', true, $post_id );
		
		if ( ! $enable_automation ) {
			return $data;
		}

		// Get current taxonomy terms for the post.
		$current_terms = wp_get_post_terms( $post_id, self::TAXONOMY_SLUG, array( 'fields' => 'slugs' ) );
		if ( is_wp_error( $current_terms ) ) {
			$current_terms = array();
		}

		$terms_to_add = array();

		// Check for moved online status.
		if ( $this->should_mark_as_moved_online( $post_id ) && ! in_array( 'moved-online', $current_terms, true ) ) {
			$terms_to_add[] = 'moved-online';
		}

		// Check for rescheduled status.
		if ( $this->should_mark_as_rescheduled( $post_id ) && ! in_array( 'rescheduled', $current_terms, true ) ) {
			$terms_to_add[] = 'rescheduled';
		}

		// If we have terms to add, modify the taxonomy terms in the data array.
		if ( ! empty( $terms_to_add ) ) {
			// Merge with existing terms.
			$new_terms = array_unique( array_merge( $current_terms, $terms_to_add ) );
			
			// Get term IDs for the slugs.
			$term_ids = array();
			foreach ( $new_terms as $term_slug ) {
				$term = get_term_by( 'slug', $term_slug, self::TAXONOMY_SLUG );
				if ( $term instanceof WP_Term ) {
					$term_ids[] = $term->term_id;
				}
			}

			// Store the term IDs to be set after post is saved.
			// We use a transient because wp_insert_post_data doesn't directly support taxonomy modifications.
			set_transient( 'gatherpress_eventstatus_terms_' . $post_id, $term_ids, HOUR_IN_SECONDS );
			
			// Hook into the save_post action to actually set the terms.
			add_action(
				'save_post_' . self::POST_TYPE_SLUG,
				function( $saved_post_id ) use ( $post_id, $term_ids, $terms_to_add ) {
					if ( $saved_post_id !== $post_id ) {
						return;
					}

					// Get the stored term IDs.
					$stored_term_ids = get_transient( 'gatherpress_eventstatus_terms_' . $post_id );
					if ( false === $stored_term_ids ) {
						return;
					}

					// Set the terms.
					wp_set_object_terms( $post_id, $stored_term_ids, self::TAXONOMY_SLUG, false );

					// Clean up the transient.
					delete_transient( 'gatherpress_eventstatus_terms_' . $post_id );

					// Fire action for each added term.
					foreach ( $terms_to_add as $term_slug ) {
						$term = get_term_by( 'slug', $term_slug, self::TAXONOMY_SLUG );
						if ( $term instanceof WP_Term ) {
							/**
							 * Fires after an event status has been automatically set.
							 *
							 * @since 0.1.0
							 *
							 * @param int     $post_id The post ID.
							 * @param string  $term_slug The status slug that was set.
							 * @param WP_Term $term The full term object.
							 */
							do_action( 'gatherpress_eventstatus_status_set', $post_id, $term_slug, $term );
						}
					}
				},
				10,
				1
			);
		}

		return $data;
	}

	/**
	 * Check if event should be marked as moved online.
	 *
	 * Detects if the event venue has changed to an online/virtual format
	 * by checking GatherPress venue meta data.
	 *
	 * @since 0.1.0
	 *
	 * @param int $post_id The post ID.
	 *
	 * @return bool True if event should be marked as moved online.
	 */
	private function should_mark_as_moved_online( int $post_id ): bool {
		// Get current venue meta.
		$venue_meta = get_post_meta( $post_id, 'gatherpress_venue', true );
		
		if ( empty( $venue_meta ) ) {
			return false;
		}

		// Check if this is an online venue.
		// GatherPress stores venue information - we look for online/virtual indicators.
		$is_online = false;
		
		// Check if venue contains online/virtual keywords.
		if ( is_array( $venue_meta ) ) {
			$venue_name = isset( $venue_meta['name'] ) ? strtolower( $venue_meta['name'] ) : '';
			$online_keywords = array( 'online', 'virtual', 'zoom', 'remote', 'webinar' );
			
			foreach ( $online_keywords as $keyword ) {
				if ( strpos( $venue_name, $keyword ) !== false ) {
					$is_online = true;
					break;
				}
			}
		}

		/**
		 * Filter whether event should be marked as moved online.
		 *
		 * @since 0.1.0
		 *
		 * @param bool  $is_online Whether the event is online.
		 * @param int   $post_id   The post ID.
		 * @param mixed $venue_meta The venue meta data.
		 */
		return apply_filters( 'gatherpress_eventstatus_is_moved_online', $is_online, $post_id, $venue_meta );
	}

	/**
	 * Check if event should be marked as rescheduled.
	 *
	 * Detects if the event date/time has been changed by comparing
	 * stored previous date values with current date values.
	 *
	 * @since 0.1.0
	 *
	 * @param int $post_id The post ID.
	 *
	 * @return bool True if event should be marked as rescheduled.
	 */
	private function should_mark_as_rescheduled( int $post_id ): bool {
		// Get current date/time from GatherPress meta.
		$current_datetime_start = get_post_meta( $post_id, 'gatherpress_datetime_start', true );
		$current_datetime_end = get_post_meta( $post_id, 'gatherpress_datetime_end', true );
		
		if ( empty( $current_datetime_start ) ) {
			return false;
		}

		// Get previously stored date/time (we'll store this for comparison).
		$previous_datetime_start = get_post_meta( $post_id, '_gatherpress_previous_datetime_start', true );
		
		// If no previous date stored, store current and return false.
		if ( empty( $previous_datetime_start ) ) {
			update_post_meta( $post_id, '_gatherpress_previous_datetime_start', $current_datetime_start );
			if ( ! empty( $current_datetime_end ) ) {
				update_post_meta( $post_id, '_gatherpress_previous_datetime_end', $current_datetime_end );
			}
			return false;
		}

		// Compare dates - if they differ, event has been rescheduled.
		$date_changed = ( $previous_datetime_start !== $current_datetime_start );
		
		// Update stored previous values for next comparison.
		if ( $date_changed ) {
			update_post_meta( $post_id, '_gatherpress_previous_datetime_start', $current_datetime_start );
			if ( ! empty( $current_datetime_end ) ) {
				update_post_meta( $post_id, '_gatherpress_previous_datetime_end', $current_datetime_end );
			}
		}

		/**
		 * Filter whether event should be marked as rescheduled.
		 *
		 * @since 0.1.0
		 *
		 * @param bool   $date_changed Whether the date has changed.
		 * @param int    $post_id      The post ID.
		 * @param string $previous_datetime_start Previous start datetime.
		 * @param string $current_datetime_start  Current start datetime.
		 */
		return apply_filters(
			'gatherpress_eventstatus_is_rescheduled',
			$date_changed,
			$post_id,
			$previous_datetime_start,
			$current_datetime_start
		);
	}

	/**
	 * Plugin activation callback.
	 *
	 * Creates default event status terms based on Schema.org EventStatusType
	 * when the plugin is activated. Checks for existing terms to avoid duplicates.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public function activate(): void {
		// Ensure taxonomy is registered.
		$this->register_taxonomy();

		// Get default terms configuration.
		$default_terms = $this->get_default_terms();

		// Create each term if it doesn't exist.
		foreach ( $default_terms as $slug => $term_data ) {
			if ( ! term_exists( $slug, self::TAXONOMY_SLUG ) ) {
				wp_insert_term(
					$term_data['name'],
					self::TAXONOMY_SLUG,
					array(
						'description' => $term_data['description'],
						'slug'        => $slug,
					)
				);
			}
		}
	}

	/**
	 * Get default event status terms.
	 *
	 * Returns an array of default event status terms following Schema.org
	 * EventStatusType specifications. Each term includes a name, slug,
	 * and description.
	 *
	 * @since 0.1.0
	 *
	 * @return array<string, array{name: string, description: string}> Array of default term configurations.
	 */
	private function get_default_terms(): array {
		$terms = array(
			'scheduled'    => array(
				'name'        => __( 'Scheduled', 'gatherpress-event-status' ),
				'description' => __( 'The event is scheduled and taking place as planned.', 'gatherpress-event-status' ),
			),
			'cancelled'    => array(
				'name'        => __( 'Cancelled', 'gatherpress-event-status' ),
				'description' => __( 'The event has been cancelled and will not take place.', 'gatherpress-event-status' ),
			),
			'moved-online' => array(
				'name'        => __( 'Moved Online', 'gatherpress-event-status' ),
				'description' => __( 'The event has been moved to an online or virtual format.', 'gatherpress-event-status' ),
			),
			'postponed'    => array(
				'name'        => __( 'Postponed', 'gatherpress-event-status' ),
				'description' => __( 'The event has been postponed to a later date.', 'gatherpress-event-status' ),
			),
			'rescheduled'  => array(
				'name'        => __( 'Rescheduled', 'gatherpress-event-status' ),
				'description' => __( 'The event has been rescheduled to a different date or time.', 'gatherpress-event-status' ),
			),
		);

		/**
		 * Filter the default event status terms.
		 *
		 * Allows modification of the default terms before creation.
		 *
		 * @since 0.1.0
		 *
		 * @param array<string, array{name: string, description: string}> $terms Default terms configuration array.
		 */
		return apply_filters( 'gatherpress_eventstatus_default_terms', $terms );
	}
}