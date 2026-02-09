# gatherpress_eventstatus_status_set


Fires after an event status has been automatically set.

## Auto-generated Example

```php
add_action(
   'gatherpress_eventstatus_status_set',
    function(
        int $post_id,
        string $term_slug,
        WP_Term $term
    ) {
        // Your code here.
    },
    10,
    3
);
```

## Parameters

- *`int`* `$post_id` The post ID.
- *`string`* `$term_slug` The status slug that was set.
- *`WP_Term`* `$term` The full term object.

## Files

- [includes/classes/class-setup.php:401](https://github.com/carstingaxion/gatherpress-event-status/blob/main/includes/classes/class-setup.php#L401)
```php
do_action( 'gatherpress_eventstatus_status_set', $post_id, $term_slug, $term )
```



[← All Hooks](Hooks.md)
