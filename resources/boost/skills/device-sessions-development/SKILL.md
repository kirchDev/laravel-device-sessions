---
name: device-sessions-development
description: 'Use kirchdev/laravel-device-sessions to list devices, revoke one device, rename devices, set up device-bound remember-me, integrate Fortify, swap a contract or test device tracking.'
---

# Device sessions development

Use this when building a "where am I signed in" screen, wiring device-bound remember-me, adapting a
2FA flow, replacing one of the package's default behaviours, or debugging why a device row did not
appear in an application that uses `kirchdev/laravel-device-sessions`.

## Listing, revoking and renaming

The package ships **no routes and no controllers**. Pass the authenticated `$user` to each action.
Use these examples in separate application methods.

### List devices

For a read-only "Where am I signed in?" screen, fetch the user's active devices, most recently
seen first. The list action makes no changes. Choose which fields to display in the application.

```php
use KirchDev\DeviceSessions\Actions\ListUserDevices;

return app(ListUserDevices::class)->execute($user);
```

### Revoke one device

Pass the **selected** row's key as a string in `$deviceId`. The action returns `false` if the device
is missing, belongs to someone else or has already been revoked. On success it marks only that
device and its active remember tokens as revoked. Other devices keep their tokens.

```php
use KirchDev\DeviceSessions\Actions\RevokeUserDevice;

return app(RevokeUserDevice::class)->execute($user, $deviceId);
```

That browser can no longer sign in with its old cookies. An open Laravel session continues and
the tracking middleware creates a new device on its next request.

### Other device operations

- To revoke **all other** devices, pass the current device ID to
  `app(RevokeOtherUserDevices::class)->execute($user, $currentDeviceId)`.
- To rename a device, use `app(UpdateUserDeviceName::class)->execute($user, $deviceId, 'Work Laptop')`.
  Both actions live in `KirchDev\DeviceSessions\Actions`.
- Mark "this device" from `$user->currentDevice()` / `$user->currentDeviceId()`, or from the
  `current_device_id` request attribute the tracking middleware sets. Do not re-derive it from the
  cookie.
- Devices carry two timestamps on purpose: `last_seen_at` is any activity (throttled by
  `device-sessions.cache.last_seen_throttle`), `last_used_at` is activity plus remember-token use.
- Revoked rows are kept for an audit/undo window and removed by `device-sessions:prune`
  (`device-sessions.prune.retention_days`, default 180). The command ships **unscheduled**:

```php
Schedule::command('device-sessions:prune')->dailyAt('03:10');
```

## Device-bound remember-me

Set the users provider in `config/auth.php` to `device-aware-eloquent` and keep your application's
user model. The default `eloquent` driver still uses the user's single `remember_token` column.

```php
// config/auth.php
'providers' => [
    'users' => [
        'driver' => 'device-aware-eloquent',
        'model' => App\Models\User::class,
    ],
],
```

### Remember this browser

When the user opts in, pass the login credentials to Laravel's session guard with remember-me enabled.

```php
use Illuminate\Support\Facades\Auth;

return Auth::attempt($credentials, remember: true);
```

The provider binds the remember token to this device. After the session expires, the browser needs
both its remember cookie and the matching device cookie to sign in again. A missing device cookie
or one from another browser fails even for the same user.

Each device has one active token, hashed at rest and rotated on a new remembered login.
`device-sessions.remember.lifetime` sets the expiry in minutes (`null` = never). Attach
`KirchDev\DeviceSessions\Http\Middleware\TrackAuthenticatedUserDevice` to authenticated routes
to track activity and record devices even for logins without remember-me.

### Log out this browser

Use the application's usual Laravel logout flow. With `device-sessions.events.enabled` on (the
default), the logout event revokes only this browser's remember token. Its device row remains
active, and other browsers stay remembered.

```php
use Illuminate\Support\Facades\Auth;

Auth::logout();
```

## Events and Fortify

- `KirchDev\DeviceSessions\Events\DeviceTouched` fires on a real (throttled) touch. Listen to it
  instead of patching the package — for instance to stamp an application-owned column:

```php
Event::listen(fn (DeviceTouched $event) => $event->user->forceFill(['last_seen_at' => now()])->save());
```

- With the default listeners, `Auth::logoutOtherDevices($password)` keeps the current device
  remembered and revokes the other devices. The latter follows
  `device-sessions.events.revoke_other_devices_on_other_device_logout`.
- Fortify is **never required**. A bridge listener queues the device cookie at the two-factor
  challenge — where the `Login` event has not fired yet — and is registered only when Fortify is
  installed. A different 2FA flow needs its own bridge, written against the `DeviceResolver` contract
  rather than against the Fortify listener.

## Swapping a contract

Every host-facing behaviour is a contract in `KirchDev\DeviceSessions\Contracts`, bound to a
`Default*` implementation. Rebind it in a service provider; do not extend or patch the shipped class.

| Contract              | Controls                                            |
| :-------------------- | :-------------------------------------------------- |
| `DeviceResolver`      | cookie → bootstrap-cache → create flow              |
| `DeviceNameResolver`  | User-Agent → a friendly name                        |
| `OsFamilyDetector`    | User-Agent → `DeviceOsFamily`                       |
| `DeviceCookieFactory` | device cookie name, TTL, SameSite                   |
| `IpMasker`            | IP minimisation (IPv4 `/24`, IPv6 `/48` by default) |
| `RememberTokenHasher` | at-rest token hashing                               |

```php
$this->app->bind(
    \KirchDev\DeviceSessions\Contracts\IpMasker::class,
    \App\Support\MyStrictIpMasker::class,
);
```

The models are swappable the same way, through `config('device-sessions.models.device')` and
`...remember_token` — resolve them from config rather than instantiating or querying the packaged
classes. Type declarations are a separate question: a hint on the packaged model constructs nothing
and an override satisfies it, so it needs no change. Where the sharper type is worth having, declare
`@use HasDeviceSessions<App\Models\User\UserDevice>` on the authenticatable and `devices()` and
`currentDevice()` return your model. The actions cannot: their `execute()` takes an `Authenticatable`
and so has nothing to bind a template to, which is why they return the packaged model and a call
site narrows it itself.

## Testing

- Drive the middleware, not the actions alone: a device row is created by
  `TrackAuthenticatedUserDevice` on an authenticated request, so a test that only calls an action
  proves nothing about the wiring.
- Give the test user the `HasDeviceSessions` trait and set the users provider driver to
  `device-aware-eloquent`, or the remember-me path under test is not the one production runs.
- Assert revocation by its effect: the device gone from `ListUserDevices`, and a remember token
  from it no longer authenticating. Nothing is deleted — `RevokeUserDevice` stamps `revoked_at` on
  the device and its tokens, and the rows only leave the tables when `device-sessions:prune` passes
  the retention window. An `assertDatabaseMissing` on the token table will fail.
- `last_seen_at` is throttled, so a second request inside the throttle window deliberately does not
  move it. Travel the clock instead of asserting on two consecutive requests.
- `keys.user_key_type` must match the users table in the test schema too; a mismatch shows up as a
  foreign-key failure at migrate time, not at assert time.
