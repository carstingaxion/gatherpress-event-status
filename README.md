# GatherPress Event Status

Contributors:      carstenbach & WordPress Telex  
Tags:              block, gatherpress, events, taxonomy, status  
Tested up to:      6.8  
Stable tag:        0.1.0  
License:           GPLv2 or later  
License URI:       https://www.gnu.org/licenses/gpl-2.0.html  

Display and manage event status for GatherPress with Schema.org compatibility.

## Description

![Archive view showing multiple events with different status styles](.wordpress-org/screenshot-1.png)

The GatherPress Event Status plugin provides a comprehensive solution for managing and displaying event statuses in GatherPress. It automatically registers a hierarchical taxonomy for event statuses and creates default terms based on Schema.org EventStatusType standards.

### Features

* Automatic registration of `gatherpress_eventstatus` taxonomy on `gatherpress_event` post type
* Creates five default event status terms following [`schema.org/EventStatusType`](https://schema.org/EventStatusType) standards:

  - EventScheduled (default)
  - EventCancelled
  - EventMovedOnline
  - EventPostponed
  - EventRescheduled

* Automatic assignment of "EventScheduled" status to new events
* Beautiful, accessible status display in both single and archive views


### Event Status Automation

The following table outlines automatic triggers and resulting behaviors for each event status:

| Event Status | Automatic Triggers | Resulting Actions & Behavior |
|--------------|-------------------|-----------------------------|
| **Scheduled** | • New event creation<br>• Event publication<br>• Removal of other status terms | • Default green status badge displayed<br>• Event appears in standard listings<br>• Full event details visible<br>• Standard archive display with green "Scheduled" badge<br>• No visual overlays or restrictions |
| **Cancelled** | • Manual assignment by event organizer<br>• Integration triggers (API/webhooks)<br>• Bulk status updates | • Red status badge with warning styling<br>• Semi-transparent overlay on archive items<br>• Cancellation message prominently displayed<br>• Event remains visible but de-emphasized<br>• Search engines receive updated Schema.org markup<br>• Attendee notification hooks available |
| **Moved Online** | • Manual assignment by event organizer<br>• Venue change to virtual location<br>• Integration triggers | • Blue status badge indicating virtual format<br>• Online event messaging displayed<br>• Standard visibility in listings<br>• Updated Schema.org eventAttendanceMode<br>• No overlay or visual de-emphasis<br>• Virtual venue details remain prominent |
| **Postponed** | • Manual assignment by event organizer<br>• Date cleared but event preserved<br>• Integration triggers | • Orange status badge indicating delay<br>• Postponement message displayed<br>• Event remains in listings<br>• No specific date shown until rescheduled<br>• Attendee notification hooks available<br>• Archive items remain fully visible |
| **Rescheduled** | • Manual assignment after date change<br>• Event date modified<br>• Integration triggers | • Purple status badge indicating new timing<br>• Rescheduling message displayed<br>• Updated date/time prominently shown<br>• New Schema.org schedule markup<br>• Standard visibility maintained<br>• Previous date context available |

### Status Behavior Details

**Visual Indicators:**
* Each status has a unique color scheme and styling
* Archive views display colored badges in the top-right corner
* Single event views show full status cards with descriptions
* Cancelled events receive an additional overlay for de-emphasis

**Accessibility:**
* All status indicators include ARIA roles and labels
* Status changes are announced to screen readers (aria-live)
* High contrast mode support ensures visibility
* Keyboard navigation fully supported

**SEO & Schema.org:**
* Event status values align with Schema.org EventStatusType
* (Search engines (can) receive accurate event status information (in the future))
* Cancelled/postponed events remain indexed but marked appropriately


### Technical Implementation

The taxonomy is fully integrated with the block editor, appearing in the inspector controls for easy status management. Archive views automatically receive appropriate CSS classes for status-specific styling.

## Installation

1. Upload the plugin files to the `/wp-content/plugins/gatherpress-event-status` directory.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. The `gatherpress_eventstatus` taxonomy and default terms are automatically created upon activation.
4. Add the "GatherPress Event Status Block" to any GatherPress event post to display the current status.

## Frequently Asked Questions

### Does this require GatherPress to be installed?

Yes, this block is designed to work with the GatherPress plugin and requires the `gatherpress_event` post type to be registered.

### Can I add custom event statuses?

Yes, the `gatherpress_eventstatus` taxonomy is hierarchical and supports adding custom terms through the WordPress admin interface or programmatically.

### What happens if I deactivate and reactivate the plugin?

The plugin checks for existing terms before creating them, so your custom terms and assignments will be preserved.

### Can I customize the status messages?

Yes, the status messages can be customized. The messages are in fact the term descriptions, which can be changed within the taxonomy terms admin-list screen.

### How does the default status assignment work?

When a new GatherPress event is created, WordPress automatically assigns the "EventScheduled" status using the default_term functionality built into WordPress.

### Can an event have multiple statuses?

Yes, the taxonomy supports multiple term assignments. For example, an event could be both "Rescheduled" and "Moved Online" if both apply.


## Screenshots

1. Archive view showing multiple events with different status styles
2. Event query block showing multiple events with different status styles
3. Event status block showing "Event Cancelled" with red styling on a singular event

## Changelog

All notable changes to this project will be documented in the [CHANGELOG.md](CHANGELOG.md).

## Developer Notes

### Hooks Available

* `gatherpress_eventstatus_default_terms` - Filter the default event status terms
* `gatherpress_eventstatus_description` - Filter the status message output

### CSS Classes

The plugin uses BEM methodology with the following structure:
* `.event-status` - Block base class
* `.event-status__label` - Status label element
* `.event-status__message` - Status message element
* `.event-status--scheduled` - Modifier for scheduled events
* `.event-status--cancelled` - Modifier for cancelled events
* `.event-status--moved-online` - Modifier for moved online events
* `.event-status--postponed` - Modifier for postponed events
* `.event-status--rescheduled` - Modifier for rescheduled events

Archive views automatically receive taxonomy-based classes (e.g., `.gatherpress_eventstatus-eventscheduled`) for targeted styling.