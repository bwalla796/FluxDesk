# FluxDesk install notes

After applying scaffold, ensure the `FluxDeskServiceProvider` is registered.

Laravel 12 uses `bootstrap/providers.php` for application providers (depending on your starter).

Add:

```php
App\Providers\FluxDeskServiceProvider::class,
```

to the providers list.
