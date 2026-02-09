# gatherpress_eventstatus_default_terms


Filter the default event status terms.

Allows modification of the default terms before creation.

## Auto-generated Example

```php
add_filter(
   'gatherpress_eventstatus_default_terms',
    function( array<string, array{name: ) {
        // Your code here.
        return array{name:;
    }
);
```

## Parameters

- *`array<string,`* `array{name:` string, description: string}> $terms Default terms configuration array.

## Files

- [includes/classes/class-setup.php:601](https://github.com/carstingaxion/gatherpress-event-status/blob/main/includes/classes/class-setup.php#L601)
```php
apply_filters( 'gatherpress_eventstatus_default_terms', $terms )
```



[← All Hooks](Hooks.md)
