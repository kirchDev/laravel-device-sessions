---
title: 'laravel-device-sessions documentation'
description: 'How device-bound sessions are put together, and how a consuming application builds on them.'
icon: 'lucide:book-open-text'
navigation: false
---

This package binds Laravel's remember-me logins to the browser they were issued to, and keeps a row per device that an application can list, rename and revoke. These pages cover the parts a reader cannot recover from the source — how the pieces hand off to each other, what revoking does and does not end, and how to build on it.

## Get started

In a Laravel 13 application with PHP 8.4 or newer, install the package and publish its migrations:

```bash
composer require kirchdev/laravel-device-sessions
php artisan vendor:publish --tag=device-sessions-migrations
php artisan migrate
```

The migrations read the configuration when they run. To change `device-sessions.keys.*` or `table_names.*`, publish the config with `--tag=device-sessions-config` and set them before migrating; `keys.user_key_type` must match the primary key of the users table. Every key is documented inline in `config/device-sessions.php`. The package registers its service provider automatically.

Add the `HasDeviceSessions` trait to the authenticatable model, and switch its auth provider to the device-aware driver:

```php
use KirchDev\DeviceSessions\Concerns\HasDeviceSessions;

class User extends Authenticatable
{
    use HasDeviceSessions;
}
```

```php
// config/auth.php
'providers' => [
    'users' => [
        'driver' => 'device-aware-eloquent', // was 'eloquent'
        'model' => App\Models\User::class,
    ],
],
```

Alias the tracking middleware and attach it to the authenticated routes:

```php
// bootstrap/app.php
use KirchDev\DeviceSessions\Http\Middleware\TrackAuthenticatedUserDevice;

->withMiddleware(fn (Middleware $middleware) => $middleware->alias([
    'track.device' => TrackAuthenticatedUserDevice::class,
]))
```

```php
Route::middleware(['auth', 'track.device'])->group(function () {
    // ...authenticated routes
});
```

Remember-me logins are now device-bound, and the device list fills automatically. Consuming applications that run Laravel Boost get the same material through `resources/boost/`.

## Sections

::page-cards
::

::page-cards{path="/contributing"}
::
