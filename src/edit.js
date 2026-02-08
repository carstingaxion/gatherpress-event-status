/**
 * Retrieves the translation of text.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-i18n/
 */
import { __ } from '@wordpress/i18n';

/**
 * React hook that is used to mark the block wrapper element.
 * It provides all the necessary props like the class name.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-block-editor/#useblockprops
 */
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { Placeholder, Spinner, PanelBody, ToggleControl } from '@wordpress/components';
import { calendar } from '@wordpress/icons';
import { useMemo } from '@wordpress/element';

/**
 * Lets webpack process CSS, SASS or SCSS files referenced in JavaScript files.
 * Those files can contain any CSS code that gets applied to the editor.
 *
 * @see https://www.npmjs.com/package/@wordpress/scripts#using-css
 */
import './editor.scss';

/**
 * The edit function describes the structure of your block in the context of the
 * editor. This represents what the editor will render when the block is used.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-edit-save/#edit
 *
 * @param {Object} props Block properties including context and attributes.
 * @return {Element} Element to render.
 */
export default function Edit( { context, attributes, setAttributes } ) {
	const { hideIfScheduled } = attributes;
	const blockProps = useBlockProps();

	// Get post ID and type from context (for query loops) or current post
	const postId = context.postId || useSelect( ( select ) => {
		const { getCurrentPostId } = select( 'core/editor' );
		return getCurrentPostId();
	}, [] );

	const postType = context.postType || useSelect( ( select ) => {
		const { getCurrentPostType } = select( 'core/editor' );
		return getCurrentPostType();
	}, [] );

	// Use useEntityProp to get the event status terms
	const [ taxTerms ] = useEntityProp(
		'postType',
		postType,
		'gatherpress_eventstatus',
		postId
	);

	const { allStatuses, isResolving } = useSelect(
		( select ) => {
			const { getEntityRecords, isResolving: checkResolving } =
				select( 'core' );

			const statuses = getEntityRecords(
				'taxonomy',
				'gatherpress_eventstatus',
				{ per_page: -1 }
			);

			return {
				allStatuses: statuses,
				isResolving: checkResolving( 'getEntityRecords', [
					'taxonomy',
					'gatherpress_eventstatus',
					{ per_page: -1 },
				] ),
			};
		},
		[]
	);

	// Memoize the eventStatuses array to prevent unnecessary re-renders
	const eventStatuses = useMemo( () => {
		if ( ! allStatuses || ! Array.isArray( allStatuses ) ) {
			return [];
		}

		if ( taxTerms && taxTerms.length > 0 ) {
			// Find all selected terms
			return allStatuses.filter( ( term ) =>
				taxTerms.includes( term.id )
			);
		}

		// If no terms selected, use the default "scheduled"
		const defaultStatus = allStatuses.find(
			( term ) => term.slug === 'scheduled'
		);

		return defaultStatus ? [ defaultStatus ] : [];
	}, [ allStatuses, taxTerms ] );

	// Check if only the default "scheduled" status is selected
	const isOnlyScheduled = eventStatuses.length === 1 && eventStatuses[0]?.slug === 'scheduled';

	// Show message if not on a GatherPress event post type
	if ( postType !== 'gatherpress_event' ) {
		return (
			<div { ...blockProps }>
				<Placeholder
					icon={ calendar }
					label={ __(
						'GatherPress Event Status',
						'gatherpress-event-status'
					) }
					instructions={ __(
						'This block can only be used on GatherPress event posts.',
						'gatherpress-event-status'
					) }
				/>
			</div>
		);
	}

	// Show loading state
	if ( isResolving ) {
		return (
			<div { ...blockProps }>
				<Placeholder
					icon={ calendar }
					label={ __(
						'GatherPress Event Status',
						'gatherpress-event-status'
					) }
				>
					<Spinner />
				</Placeholder>
			</div>
		);
	}

	// Show message if no statuses found
	if ( ! eventStatuses || eventStatuses.length === 0 ) {
		return (
			<div { ...blockProps }>
				<Placeholder
					icon={ calendar }
					label={ __(
						'GatherPress Event Status',
						'gatherpress-event-status'
					) }
					instructions={ __(
						'No event status assigned.',
						'gatherpress-event-status'
					) }
				/>
			</div>
		);
	}

	// Show placeholder if hideIfScheduled is enabled and only scheduled status
	if ( hideIfScheduled && isOnlyScheduled ) {
		return (
			<>
				<InspectorControls>
					<PanelBody
						title={ __( 'Display Settings', 'gatherpress-event-status' ) }
						initialOpen={ true }
					>
						<ToggleControl
							label={ __(
								'Hide when Scheduled',
								'gatherpress-event-status'
							) }
							checked={ hideIfScheduled }
							onChange={ ( value ) =>
								setAttributes( { hideIfScheduled: value } )
							}
							help={ __(
								'Hide the block when only the default "Scheduled" status is selected.',
								'gatherpress-event-status'
							) }
						/>
					</PanelBody>
				</InspectorControls>
				<div { ...blockProps }>
					<Placeholder
						icon={ calendar }
						label={ __(
							'GatherPress Event Status',
							'gatherpress-event-status'
						) }
						instructions={ __(
							'This block is hidden because the event has the default "Scheduled" status. Change the status or disable "Hide when Scheduled" in the block settings to show the block.',
							'gatherpress-event-status'
						) }
					/>
				</div>
			</>
		);
	}

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={ __( 'Display Settings', 'gatherpress-event-status' ) }
					initialOpen={ true }
				>
					<ToggleControl
						label={ __(
							'Hide when Scheduled',
							'gatherpress-event-status'
						) }
						checked={ hideIfScheduled }
						onChange={ ( value ) =>
							setAttributes( { hideIfScheduled: value } )
						}
						help={ __(
							'Hide the block when only the default "Scheduled" status is selected.',
							'gatherpress-event-status'
						) }
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				{ eventStatuses.map( ( status ) => {
					const statusSlug = status.slug;
					const statusName = status.name;
					const statusMessage =
						status.description ||
						__(
							'Event status information.',
							'gatherpress-event-status'
						);
					const statusModifier = statusSlug.toLowerCase();

					return (
						<div
							key={ status.id }
							className={ `event-status event-status--${ statusModifier }` }
							data-status={ statusSlug }
							data-status-label={ statusName }
						>
							<div className="event-status__label">
								{ statusName }
							</div>
							<div className="event-status__message">
								{ statusMessage }
							</div>
						</div>
					);
				} ) }
			</div>
		</>
	);
}
