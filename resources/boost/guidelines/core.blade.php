# Laravel Device Sessions

`kirchdev/laravel-device-sessions` gives an application a per-device session list ("where am I
signed in"), device-bound remember-me tokens and privacy-respecting IP handling. Everything is
configured in `config/device-sessions.php`.

Use `device-sessions-development` to list devices, revoke one device or set up device-bound remember-me.
Skip `device-sessions-development` for unrelated Laravel tasks such as validating a contact form.

## Setup order (do not reorder)
- Publish the config first: `{{ $assist->artisanCommand('vendor:publish --tag=device-sessions-config') }}`.
- Set `device-sessions.keys.*` (`id` / `uuid` / `ulid`) and `table_names.*` **before** migrating — the
  migrations read the config at run time, and `keys.user_key_type` must match the users-table primary
  key or the foreign key will not line up.
- The package ships migrations but never loads them. Publish them once, then migrate:
  `{{ $assist->artisanCommand('vendor:publish --tag=device-sessions-migrations') }}` and
  `{{ $assist->artisanCommand('migrate') }}`.
- Add the `KirchDev\DeviceSessions\Concerns\HasDeviceSessions` trait to the authenticatable model.
- **Device-bound remember-me** — `device-aware-eloquent` must be the users provider's `driver` in
  `config/auth.php`. A returning browser needs the remember cookie and its matching device cookie.
  The default `eloquent` driver still uses the user's single `remember_token` column.
- Alias `KirchDev\DeviceSessions\Http\Middleware\TrackAuthenticatedUserDevice` and attach it to the
  authenticated routes. It is what populates the device list and exposes the `current_device_id`
  request attribute.

## Managing devices
- The package ships **no routes**. Resolve actions under `KirchDev\DeviceSessions\Actions` from the
  container and pass the authenticated user to `execute(...)`.
- **List devices** — `ListUserDevices` is read-only. It returns active devices, most recently seen first.
- **Revoke one device** — `RevokeUserDevice` takes the selected device ID and revokes that device and
  its remember tokens. Other devices and open Laravel sessions stay signed in.
- Reserve `RevokeOtherUserDevices` for revoking every device except the current one. Rename a device
  with `UpdateUserDeviceName`.
- Read the current device through `$user->currentDevice()` / `$user->currentDeviceId()` or the
  `current_device_id` request attribute; do not re-derive it from the cookie.
- Log the current browser out with `Auth::logout()`. With the default listeners, only its remember
  token is revoked. The device row stays active.
- Revoked devices are retained for an audit window and removed by `device-sessions:prune`, which
  ships **unscheduled** — the application wires it into its own scheduler.

## Extending it
- Resolve the models through `config('device-sessions.models.*')` — user, device and remember token
  are all swappable. Never `new`, `::query()` or `::find()` on `KirchDev\DeviceSessions\Models\*`:
  the application's own subclass carries its key generation, casts and model events, and an
  application without a morph map stores the class it resolved, so a row written through the
  packaged class names a different class than every row beside it and quietly stops matching.
- That rule is about resolution, not about type declarations. A type-hint or a `@param`/`@return`
  constructs nothing, and an application's subclass satisfies a hint on the packaged class, so
  neither needs changing. Narrow one only where the generics carry the type: declare
  `{{ '@'.'use' }} HasDeviceSessions<App\Models\User\UserDevice>` on the authenticatable and `devices()` and
  `currentDevice()` return that model. The actions cannot do the same: their `execute()` takes an
  `Authenticatable`, which gives a template nothing to bind to, so they stay on the packaged model
  and a call site narrows it itself when it wants to. Never add an annotation purely to narrow a
  type.
- Customise behaviour by rebinding a contract in `KirchDev\DeviceSessions\Contracts`
  (`IpMasker`, `DeviceNameResolver`, `OsFamilyDetector`, `DeviceCookieFactory`, `DeviceResolver`,
  `RememberTokenHasher`), never by extending or patching the shipped `Default*` classes.
- React to activity with the `KirchDev\DeviceSessions\Events\DeviceTouched` event rather than
  reaching into the touch path.
