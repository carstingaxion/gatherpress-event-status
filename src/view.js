/**
 * Frontend JavaScript for GatherPress Event Status Block
 *
 * Handles any interactive behavior on the front end.
 * Currently minimal as the block is primarily display-focused.
 *
 * @package
 * @since 0.1.0
 */

/**
 * Initialize block behavior on DOM ready.
 *
 * Sets up any necessary event listeners or dynamic behavior
 * for the event status blocks on the page.
 *
 * @since 0.1.0
 *
 * @return {void}
 */
( function () {
	'use strict';

	/**
	 * Initialize on DOM ready.
	 *
	 * Waits for the DOM to be fully loaded before executing
	 * any block-specific JavaScript.
	 */
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}

	/**
	 * Initialize block functionality.
	 *
	 * Sets up any interactive features for the event status blocks.
	 * Currently adds accessibility enhancements and semantic attributes.
	 *
	 * @since 0.1.0
	 *
	 * @return {void}
	 */
	function init() {
		const statusBlocks = document.querySelectorAll( '.event-status' );

		if ( statusBlocks.length === 0 ) {
			return;
		}

		statusBlocks.forEach( function ( block ) {
			// Add ARIA role for better accessibility
			if ( ! block.hasAttribute( 'role' ) ) {
				block.setAttribute( 'role', 'status' );
			}

			// Add aria-live for dynamic updates (future enhancement)
			if ( ! block.hasAttribute( 'aria-live' ) ) {
				block.setAttribute( 'aria-live', 'polite' );
			}

			// Extract status class for semantic marking
			const classList = Array.from( block.classList );
			const statusClass = classList.find( function ( className ) {
				return className.startsWith( 'event-status--' );
			} );

			if ( statusClass ) {
				const statusType = statusClass.replace( 'event-status--', '' );
				block.setAttribute( 'data-event-status', statusType );
			}
		} );
	}
} )();
