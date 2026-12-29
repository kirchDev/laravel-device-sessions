<?php

declare(strict_types=1);

use Illuminate\Auth\SessionGuard;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use KirchDev\DeviceSessions\Actions\RevokeUserDevice;
use KirchDev\DeviceSessions\Models\UserDevice;
use KirchDev\DeviceSessions\Models\UserDeviceRememberToken;

it('logs a returning user back in from a device-bound remember cookie', function () {
    $user = makeUser();

    // --- Login with "remember me" within a request that has a session ---
    $loginRequest = Request::create('/login', 'POST');
    $loginRequest->setLaravelSession(app('session')->driver());
    app()->instance('request', $loginRequest);

    Auth::forgetGuards();
    /** @var SessionGuard $guard */
    $guard = Auth::guard('web');
    $guard->setRequest($loginRequest);
    $guard->login($user, true);

    $recallerName = $guard->getRecallerName();
    $queued = collect(Cookie::getQueuedCookies());
    $recaller = $queued->first(fn ($c) => $c->getName() === $recallerName);
    $deviceCookie = $queued->first(fn ($c) => $c->getName() === 'device');

    expect($recaller)->not->toBeNull('remember cookie should be queued')
        ->and($deviceCookie)->not->toBeNull('device cookie should be queued')
        ->and(UserDevice::query()->where('user_id', $user->getKey())->count())->toBe(1);

    // --- Fresh request: no session user, only the cookies the browser carries ---
    app('session')->driver()->flush();
    Auth::forgetGuards();

    $returning = Request::create('/');
    $returning->setLaravelSession(app('session')->driver());
    $returning->cookies->set($recallerName, $recaller->getValue());
    $returning->cookies->set('device', $deviceCookie->getValue());
    app()->instance('request', $returning);

    /** @var SessionGuard $guard2 */
    $guard2 = Auth::guard('web');
    $guard2->setRequest($returning);

    $resolved = $guard2->user();

    expect($resolved)->not->toBeNull('user should be resolved via the device-bound remember token')
        ->and($resolved->getAuthIdentifier())->toBe($user->getAuthIdentifier())
        ->and($guard2->viaRemember())->toBeTrue();
});

it('does not log a returning user in without the device cookie', function () {
    $user = makeUser();

    $loginRequest = Request::create('/login', 'POST');
    $loginRequest->setLaravelSession(app('session')->driver());
    app()->instance('request', $loginRequest);

    Auth::forgetGuards();
    /** @var SessionGuard $guard */
    $guard = Auth::guard('web');
    $guard->setRequest($loginRequest);
    $guard->login($user, true);

    $recaller = collect(Cookie::getQueuedCookies())
        ->first(fn ($c) => $c->getName() === $guard->getRecallerName());

    app('session')->driver()->flush();
    Auth::forgetGuards();

    // Recaller present, but the device cookie is missing → token must not bind.
    $returning = Request::create('/');
    $returning->setLaravelSession(app('session')->driver());
    $returning->cookies->set($guard->getRecallerName(), $recaller->getValue());
    app()->instance('request', $returning);

    $guard2 = Auth::guard('web');
    $guard2->setRequest($returning);

    expect($guard2->user())->toBeNull();
});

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

    $queued = collect(Cookie::getQueuedCookies());

    return [
        'recallerName' => $guard->getRecallerName(),
        'recaller' => $queued->first(fn ($c) => $c->getName() === $guard->getRecallerName()),
        'device' => $queued->first(fn ($c) => $c->getName() === 'device'),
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

it('binds a device token for a user whose remember_token column predates the package', function () {
    $user = makeUser();
    DB::table('users')->where('id', $user->getKey())->update(['remember_token' => 'left-over-from-stock-laravel']);

    // Loaded the way Auth::attempt() loads it — through the configured provider.
    $loaded = Auth::guard('web')->getProvider()->retrieveByCredentials(['email' => $user->email]);
    $cookies = rememberLogin($loaded);

    expect($cookies['device'])->not->toBeNull('device cookie should be queued')
        ->and(UserDeviceRememberToken::query()->count())->toBe(1)
        ->and(DB::table('users')->where('id', $user->getKey())->value('remember_token'))->toBeNull();

    $guard = recallFrom($cookies);

    expect($guard->user()?->getAuthIdentifier())->toBe($user->getAuthIdentifier())
        ->and($guard->viaRemember())->toBeTrue();
});

it('keeps the plaintext remember token out of the users table when the user is saved after login', function () {
    $user = makeUser();

    rememberLogin($user);
    $user->forceFill(['name' => 'Renamed after login'])->save();

    expect(DB::table('users')->where('id', $user->getKey())->value('remember_token'))->toBeNull();
});

it('stamps the device as used when a remember token logs the user back in', function () {
    $user = makeUser();
    $cookies = rememberLogin($user);

    $device = UserDevice::query()->where('user_id', $user->getKey())->sole();
    $device->forceFill(['last_used_at' => now()->subDay()])->save();

    $this->travel(5)->minutes();
    recallFrom($cookies)->user();

    expect($device->refresh()->last_used_at->greaterThan(now()->subMinute()))->toBeTrue();
});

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

it('ends the remember-me login of the device that logs out and of no other', function (string $logout) {
    $user = makeUser();
    $first = rememberLoginFromNewBrowser($user);
    $second = rememberLoginFromNewBrowser($user);

    expect($first['device']->getValue())->not->toBe($second['device']->getValue());

    recallFrom($first)->{$logout}();

    expect(recallFrom($first)->user())->toBeNull()
        ->and(recallFrom($second)->user()?->getAuthIdentifier())->toBe($user->getAuthIdentifier());
})->with(['logout', 'logoutCurrentDevice']);

it('leaves the remember token alone when a guard on another provider logs out', function () {
    config()->set('auth.providers.plain', ['driver' => 'eloquent', 'model' => $this->userModelClass()]);
    config()->set('auth.guards.plain', ['driver' => 'session', 'provider' => 'plain']);

    $user = makeUser();
    $cookies = rememberLogin($user);

    recallFrom($cookies);
    $plain = Auth::guard('plain');
    $plain->setUser($user);
    $plain->logout();

    expect(recallFrom($cookies)->user())->not->toBeNull();
});

it('keeps the current device remembered after logging out the other devices', function () {
    $user = makeUser();
    $user->forceFill(['password' => Hash::make('secret-password')])->save();

    $current = rememberLoginFromNewBrowser($user);
    $other = rememberLoginFromNewBrowser($user);

    $guard = recallFrom($current);
    $guard->logoutOtherDevices('secret-password');
    $renewed = [...$current, 'recaller' => Cookie::queued($guard->getRecallerName())];

    expect(recallFrom($renewed)->user()?->getAuthIdentifier())->toBe($user->getAuthIdentifier())
        ->and(recallFrom($current)->user())->toBeNull()
        ->and(recallFrom($other)->user())->toBeNull()
        ->and(UserDevice::query()->whereNull('revoked_at')->count())->toBe(1);
});

it('does not remember a revoked device again when it logs out the other devices', function () {
    $user = makeUser();
    $user->forceFill(['password' => Hash::make('secret-password')])->save();

    $cookies = rememberLoginFromNewBrowser($user);
    $guard = recallFrom($cookies);
    $guard->user();
    app(RevokeUserDevice::class)->execute($user, $cookies['device']->getValue());
    $guard->logoutOtherDevices('secret-password');

    expect(UserDeviceRememberToken::query()->whereNull('revoked_at')->exists())->toBeFalse()
        ->and(UserDevice::query()->count())->toBe(1);
});
