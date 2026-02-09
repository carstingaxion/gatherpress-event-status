# gatherpress_eventstatus_enable_automation


Filter whether to enable automatic status detection.

## Auto-generated Example

```php
add_filter(
   'gatherpress_eventstatus_enable_automation',
    function(
        bool $enable,
        int $post_id
    ) {
        // Your code here.
        return $enable;
    },
    10,
    2
);
```

## Parameters

- *`bool`* `$enable` Whether to enable automatic status updates.
- *`int`* `$post_id` The post ID.

## Files

- [includes/classes/class-setup.php:326](https://github.com/carstingaxion/gatherpress-event-status/blob/main/includes/classes/class-setup.php#L326)
```php
apply_filters( 'gatherpress_eventstatus_enable_automation', true, $post_id )
```



[← All Hooks](Hooks.md)
