# gatherpress_eventstatus_is_moved_online


Filter whether event should be marked as moved online.

## Auto-generated Example

```php
add_filter(
   'gatherpress_eventstatus_is_moved_online',
    function(
        bool $is_online,
        int $post_id,
        mixed $venue_meta
    ) {
        // Your code here.
        return $is_online;
    },
    10,
    3
);
```

## Parameters

- *`bool`* `$is_online` Whether the event is online.
- *`int`* `$post_id` The post ID.
- *`mixed`* `$venue_meta` The venue meta data.

## Files

- [includes/classes/class-setup.php:459](https://github.com/carstingaxion/gatherpress-event-status/blob/main/includes/classes/class-setup.php#L459)
```php
apply_filters( 'gatherpress_eventstatus_is_moved_online', $is_online, $post_id, $venue_meta )
```



[← All Hooks](Hooks.md)
