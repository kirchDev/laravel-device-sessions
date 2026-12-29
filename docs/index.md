---
title: 'laravel-device-sessions documentation'
description: 'How device-bound sessions are put together, and how a consuming application builds on them.'
icon: 'lucide:book-open-text'
navigation: false
---

This package binds Laravel's remember-me logins to the browser they were issued to, and keeps a row per device that an application can list, rename and revoke. These pages cover the parts a reader cannot recover from the source — how the pieces hand off to each other, what revoking does and does not end, and how to build on it.

## Get started

In a Laravel 13 application with PHP 8.4 or newer, install the package and publish its configuration. Laravel registers the service provider automatically.

```bash
composer require kirchdev/laravel-device-sessions
php artisan vendor:publish --tag=device-sessions-config
```

Before migrating, check `keys.*` and `table_names.*` in `config/device-sessions.php`. Both `keys.primary_key_type` and `keys.user_key_type` default to `id`. Set `keys.user_key_type` to match the primary key type of your users table (`id`, `uuid` or `ulid`).

Publish the migrations once. They read these settings when you run them.

```bash
php artisan vendor:publish --tag=device-sessions-migrations
php artisan migrate
```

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

Remember-me logins are now device-bound, and the device list fills automatically.

If you use Laravel Boost, run `php artisan boost:install` and choose **AI Guidelines** and **Agent Skills**. Select `kirchdev/laravel-device-sessions` from the third-party packages to install its guideline and the `device-sessions-development` skill.

## Sections

### Concepts

::page-cards{path="/concepts"}
::

### Guides

::page-cards{path="/guides"}
::

### Contributing

::page-cards{path="/contributing"}
::
