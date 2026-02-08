<?php
/**
 * Class that orchestrates the blocks rendering process.
 *
 * @package GatherpressEventStatus
 */

declare(strict_types=1);

namespace Gatherpress_Event_Status;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit; // @codeCoverageIgnore

/**
 * Render callback class implementing singleton pattern.
 *
 * Handles the rendering logic for the event status block, including
 * retrieving the current event status, generating appropriate messages,
 * and outputting properly formatted HTML with BEM class structure.
 *
 * @since 0.1.0
 */
class Block {

    /**
     * Single instance of the class.
     *
     * @since 0.1.0
     * @var Block|null
     */
    private static ?Block $instance = null;

    /**
     * Get singleton instance.
     *
     * Ensures only one instance of the render class is loaded or can be loaded.
     *
     * @since 0.1.0
     *
     * @return Block Single instance of the class.
     */
    public static function get_instance(): Block {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor.
     *
     * Private constructor to prevent direct instantiation.
     *
     * @since 0.1.0
     */
    private function __construct() {}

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
     * Render the block content.
     *
     * Generates the HTML output for the event status block based on
     * the current post's event status taxonomy term. Includes proper
     * error handling and fallback behavior.
     *
     * @since 0.1.0
     *
     * @param array<string, mixed> $attributes Block attributes from block.json.
     * @param string               $content    Block default content.
     * @param \WP_Block             $block      Block instance.
     *
     * @return string HTML output for the block.
     */
    public function render( array $attributes, string $content, \WP_Block $block ): string {
        // Get the hideIfScheduled attribute (defaults to true).
        $hide_if_scheduled = isset( $attributes['hideIfScheduled'] ) ? (bool) $attributes['hideIfScheduled'] : true;

        // Get the current post ID from block context.
        $post_id = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : get_the_ID();

        if ( ! $post_id ) {
            return '';
        }

        // Verify this is a GatherPress event post.
        $post_type = get_post_type( $post_id );
        if ( 'gatherpress_event' !== $post_type ) {
            return '';
        }

        // Get the event status terms.
        $status_terms = get_the_terms( $post_id, 'gatherpress_eventstatus' );

        // Handle case where no status is set or there's an error.
        if ( ! is_array( $status_terms ) || is_wp_error( $status_terms ) ) {
            // Get the default term.
            $default_term = get_term_by( 'slug', 'scheduled', 'gatherpress_eventstatus' );
        
            if ( $default_term instanceof \WP_Term && ! is_wp_error( $default_term ) ) {
                $status_terms = array( $default_term );
            } else {
                return '';
            }
        }

        // Check if we should hide the block (only scheduled status and hideIfScheduled is enabled).
        $is_only_scheduled = count( $status_terms ) === 1 && $status_terms[0]->slug === 'scheduled';
        
        if ( $hide_if_scheduled && $is_only_scheduled ) {
            return '';
        }

        // Generate block wrapper attributes.
        $wrapper_attributes = get_block_wrapper_attributes(
            array(
                'class' => 'event-status-wrapper',
            )
        );

        // Build the HTML output.
        ob_start();
        ?>
    <div <?php echo $wrapper_attributes; ?>>
        <?php foreach ( $status_terms as $status_term ) { ?>
            <?php
            if ( ! $status_term instanceof \WP_Term ) {
                continue;
            }

            $status_slug = $status_term->slug;
            $status_name = $status_term->name;
            
            // Use the term description as the status message.
            $status_message = ! empty( $status_term->description ) ? $status_term->description : $this->get_fallback_message( $status_slug );

            /**
             * Filter the event status message.
             *
             * Allows customization of the status message for each status type.
             *
             * @since 0.1.0
             *
             * @param string  $status_message The status message.
             * @param string  $status_slug    The event status slug.
             * @param \WP_Term $status_term    The full term object.
             */
            $status_message = apply_filters( 'gatherpress_eventstatus_description', $status_message, $status_slug, $status_term );

            // Generate BEM modifier class.
            $status_modifier = strtolower( $status_slug );
            ?>
            <div 
					class="event-status event-status--<?php echo esc_attr( $status_modifier ); ?>" 
					role="status" 
					aria-live="polite" 
					data-status="<?php echo esc_attr( $status_slug ); ?>"
					data-status-label="<?php echo esc_attr( $status_name ); ?>"
				>
                <div class="event-status__label">
                    <?php echo esc_html( $status_name ); ?>
                </div>
                <div class="event-status__message">
                    <?php echo esc_html( $status_message ); ?>
                </div>
            </div>
        <?php } ?>
    </div>
        <?php
        return (string) ob_get_clean();
    }

    /**
     * Get fallback status message for a given status slug.
     *
     * Returns the appropriate fallback descriptive message for each event status type
     * if the term description is empty. These messages match the default term descriptions.
     *
     * @since 0.1.0
     *
     * @param string $status_slug The event status slug.
     *
     * @return string The fallback status message.
     */
    private function get_fallback_message( string $status_slug ): string {
        $messages = array(
            'scheduled'    => __( 'The event is scheduled and taking place as planned.', 'gatherpress-event-status' ),
            'cancelled'    => __( 'The event has been cancelled and will not take place.', 'gatherpress-event-status' ),
            'moved-online' => __( 'The event has been moved to an online or virtual format.', 'gatherpress-event-status' ),
            'postponed'    => __( 'The event has been postponed to a later date.', 'gatherpress-event-status' ),
            'rescheduled'  => __( 'The event has been rescheduled to a different date or time.', 'gatherpress-event-status' ),
        );

        return isset( $messages[ $status_slug ] ) ? $messages[ $status_slug ] : $messages['scheduled'];
    }
}