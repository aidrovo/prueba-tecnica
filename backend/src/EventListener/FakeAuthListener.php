<?php

namespace App\EventListener;

use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

#[AsEventListener(
    event: KernelEvents::REQUEST,
    priority: -100 // 🔥 CLAVE
)]
class FakeAuthListener
{
    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();

        // ✅ Allow CORS preflight
        if ($request->getMethod() === 'OPTIONS') {
            return;
        }

        if (!$request->headers->has('X-USER-ID')) {
            throw new BadRequestException('Missing X-USER-ID header');
        }

        if (!$request->headers->has('X-ROLE')) {
            throw new BadRequestException('Missing X-ROLE header');
        }
    }
}
