# gatherpress_eventstatus_is_rescheduled


Filter whether event should be marked as rescheduled.

## Auto-generated Example

```php
add_filter(
   'gatherpress_eventstatus_is_rescheduled',
    function(
        bool $date_changed,
        int $post_id,
        string $previous_datetime_start,
        string $current_datetime_start
    ) {
        // Your code here.
        return $date_changed;
    },
    10,
    4
);
```

## Parameters

- *`bool`* `$date_changed` Whether the date has changed.
- *`int`* `$post_id` The post ID.
- *`string`* `$previous_datetime_start` Previous start datetime.
- *`string`* `$current_datetime_start` Current start datetime.

## Files

- [includes/classes/class-setup.php:516](https://github.com/carstingaxion/gatherpress-event-status/blob/main/includes/classes/class-setup.php#L516)
```php
apply_filters(
			'gatherpress_eventstatus_is_rescheduled',
			$date_changed,
			$post_id,
			$previous_datetime_start,
			$current_datetime_start
		)
```



[← All Hooks](Hooks.md)
