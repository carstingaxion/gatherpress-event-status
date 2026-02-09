# gatherpress_eventstatus_description


Filter the event status message.

Allows customization of the status message for each status type.

## Auto-generated Example

```php
add_filter(
   'gatherpress_eventstatus_description',
    function(
        string $status_message,
        string $status_slug,
        WP_Term $status_term
    ) {
        // Your code here.
        return $status_message;
    },
    10,
    3
);
```

## Parameters

- *`string`* `$status_message` The status message.
- *`string`* `$status_slug` The event status slug.
- *`WP_Term`* `$status_term` The full term object.

## Files

- [includes/classes/class-block.php:168](https://github.com/carstingaxion/gatherpress-event-status/blob/main/includes/classes/class-block.php#L168)
```php
apply_filters( 'gatherpress_eventstatus_description', $status_message, $status_slug, $status_term )
```



[← All Hooks](Hooks.md)
