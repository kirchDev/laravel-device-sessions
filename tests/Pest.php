<?php

declare(strict_types=1);

use Illuminate\Auth\SessionGuard;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use KirchDev\DeviceSessions\Models\UserDevice;
use KirchDev\DeviceSessions\Tests\Fixtures\User;
use KirchDev\DeviceSessions\Tests\TestCase;
use KirchDev\DeviceSessions\Tests\UlidKeysTestCase;
use KirchDev\DeviceSessions\Tests\UuidKeysTestCase;

pest()->extend(TestCase::class)->in('Feature');
pest()->extend(UuidKeysTestCase::class)->in('UuidKeys');
pest()->extend(UlidKeysTestCase::class)->in('UlidKeys');

function makeUser(string $email = 'test@example.com'): User
{
    // Recent Laravel 13 releases refuse a remember-me recall for a user without a string password.
    return User::create(['name' => 'Test', 'email' => $email, 'password' => 'not-a-real-password-hash']);
}

function requestWith(
    string $userAgent = 'Mozilla/5.0 (Windows NT 10.0; Win64) Chrome/120.0',
    string $ip = '203.0.113.55',
): Request {
    $request = Request::create('/');
    $request->headers->set('User-Agent', $userAgent);
    $request->server->set('REMOTE_ADDR', $ip);

    return $request;
}

function makeDevice(User $user, string $name = 'Device'): UserDevice
{
    /** @var UserDevice $device */
    $device = UserDevice::query()->create([
        'user_id' => $user->getKey(),
        'type' => 'web',
        'os_family' => 'unknown',
        'name' => $name,
    ]);

    $device->rememberTokens()->create(['token_hash' => hash('sha256', $name)]);

    return $device;
}

/**
 * Log the user in with "remember me" and return the cookies the response queues.
 *
 * @return array{recallerName: string, recaller: ?Symfony\Component\HttpFoundation\Cookie, device: ?Symfony\Component\HttpFoundation\Cookie}
 */
function rememberLogin(Authenticatable $user): array
{
    $loginRequest = Request::create('/login', 'POST');
    $loginRequest->setLaravelSession(app('session')->driver());
    app()->instance('request', $loginRequest);

    Auth::forgetGuards();
    /** @var SessionGuard $guard */
    $guard = Auth::guard('web');
    $guard->setRequest($loginRequest);
    $guard->login($user, true);

    return rememberCookies($guard);
}

/**
 * @return array{recallerName: string, recaller: ?Symfony\Component\HttpFoundation\Cookie, device: ?Symfony\Component\HttpFoundation\Cookie}
 */
function rememberCookies(SessionGuard $guard): array
{
    return [
        'recallerName' => $guard->getRecallerName(),
        'recaller' => Cookie::queued($guard->getRecallerName()),
        'device' => Cookie::queued('device'),
    ];
}

/**
 * A fresh request that carries only the given cookies, resolved through the guard.
 *
 * @param  array{recallerName: string, recaller: ?Symfony\Component\HttpFoundation\Cookie, device: ?Symfony\Component\HttpFoundation\Cookie}  $cookies
 */
function recallFrom(array $cookies): SessionGuard
{
    app('session')->driver()->flush();
    Auth::forgetGuards();
    Cookie::flushQueuedCookies();

    $returning = Request::create('/');
    $returning->setLaravelSession(app('session')->driver());
    $returning->cookies->set($cookies['recallerName'], $cookies['recaller']?->getValue());
    $returning->cookies->set('device', $cookies['device']?->getValue());
    app()->instance('request', $returning);

    /** @var SessionGuard $guard */
    $guard = Auth::guard('web');
    $guard->setRequest($returning);

    return $guard;
}

/**
 * Log in with "remember me" from a browser with a session of its own, as a second device would.
 *
 * @return array{recallerName: string, recaller: ?Symfony\Component\HttpFoundation\Cookie, device: ?Symfony\Component\HttpFoundation\Cookie}
 */
function rememberLoginFromNewBrowser(Authenticatable $user): array
{
    app('session')->driver()->flush();
    app('session')->driver()->setId(null);
    Cookie::flushQueuedCookies();

    // A browser of its own also means a user loaded fresh, without the last login's token.
    return rememberLogin(Auth::guard('web')->getProvider()->retrieveById($user->getAuthIdentifier()));
}
