---
title: 'Guides'
description: 'Build the device list a user sees, and wire the package into a login flow it does not know.'
icon: 'lucide:map'
---

Your application supplies the routes and views for managing devices. Each guide ends with a checklist.

## When to identify the browser

On the device list route, `track.device` sets the ID that `currentDeviceId()` returns, even before the browser sends its first device cookie. In a custom two-factor flow, resolve the device and queue its cookie when you issue the challenge. The Fortify bridge does this automatically.

::page-cards{path="/guides"}
::
