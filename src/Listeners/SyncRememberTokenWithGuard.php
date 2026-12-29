<?php

declare(strict_types=1);

namespace KirchDev\DeviceSessions\Listeners;

use Illuminate\Auth\Events\CurrentDeviceLogout;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\OtherDeviceLogout;
use Illuminate\Auth\SessionGuard;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use KirchDev\DeviceSessions\Auth\DeviceAwareEloquentUserProvider;
use KirchDev\DeviceSessions\Models\UserDevice;
use KirchDev\DeviceSessions\Support\DeviceSessions;

/**
 * Covers the two moments at which Laravel's session guard reads the remember token off
 * the user model. Under the device-aware driver that column is always empty, so the guard
 * neither rotates the token at logout nor has one to put into the cookie it re-queues in
 * logoutOtherDevices().
 */
final class SyncRememberTokenWithGuard
{
    /**
     * End the current device's remember-me login, so a copy of its cookies cannot log in again.
     */
    public function revokeOnLogout(Logout|CurrentDeviceLogout $event): void
    {
        /** @var Authenticatable|null $user */
        $user = $event->user;

        if ($user === null || $this->deviceAwareGuard($event->guard) === null) {
            return;
        }

        $this->currentDevice($user)
            ?->rememberTokens()
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);
    }

    /**
     * Give the current device a fresh token in place of the empty one the guard has queued.
     * A device without a live token is left alone: it was not remembered, or was revoked.
     */
    public function reissueOnOtherDeviceLogout(OtherDeviceLogout $event): void
    {
        $guard = $this->deviceAwareGuard($event->guard);
        $recaller = $guard?->getCookieJar()->queued($guard->getRecallerName());

        if ($guard === null || $recaller === null) {
            return;
        }

        // user id | remember token | password hash
        $segments = explode('|', (string) $recaller->getValue(), 3);

        if (count($segments) !== 3 || $segments[1] !== '') {
            return;
        }

        $remembered = $this->currentDevice($event->user)
            ?->rememberTokens()
            ->whereNull('revoked_at')
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->exists();

        if ($remembered !== true) {
            return;
        }

        $segments[1] = Str::random(60);

        $guard->getProvider()->updateRememberToken($event->user, $segments[1]);
        $guard->getCookieJar()->queue($recaller->withValue(implode('|', $segments)));
    }

    private function deviceAwareGuard(string $name): ?SessionGuard
    {
        $guard = Auth::guard($name);

        return $guard instanceof SessionGuard && $guard->getProvider() instanceof DeviceAwareEloquentUserProvider
            ? $guard
            : null;
    }

    private function currentDevice(Authenticatable $user): ?UserDevice
    {
        $deviceId = DeviceSessions::currentDeviceId();

        if ($deviceId === null) {
            return null;
        }

        return DeviceSessions::deviceModel()::query()
            ->whereKey($deviceId)
            ->where(DeviceSessions::userForeignKey(), $user->getAuthIdentifier())
            ->whereNull('revoked_at')
            ->first();
    }
}
