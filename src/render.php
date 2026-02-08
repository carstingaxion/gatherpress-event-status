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


if ( ! class_exists( '\Gatherpress_Event_Status\Block' ) ) {
	return;
}

/**
 * Render the block.
 *
 * Gets the singleton instance and calls the render method to generate
 * the block output.
 *
 * @since 0.1.0
 *
 * @param array<string, mixed> $attributes Block attributes from block.json.
 * @param string               $content    Block default content.
 * @param \WP_Block             $block      Block instance.
 *
 * @return string HTML output for the block.
 */
$gatherpress_event_status_block = Block::get_instance();
echo $gatherpress_event_status_block->render( $attributes, $content, $block );