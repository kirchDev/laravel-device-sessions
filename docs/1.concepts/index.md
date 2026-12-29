---
title: 'Concepts'
description: 'How a login becomes a device, and what a device row does and does not control.'
icon: 'lucide:compass'
---

A device row links a browser to a user. The device cookie tells the package which row to look up.

## Why a browser can reappear after revocation

Revoking a device disables its remember-me tokens. If the browser still has an open session, `track.device` can create a new row for it on the next authenticated request.

::page-cards{path="/concepts"}
::
