<?php

declare(strict_types=1);

namespace WorkPlanner\Support;

use WorkPlanner\Contracts\AuthorizationInterface;
use WorkPlanner\Contracts\CsrfInterface;
use WorkPlanner\Contracts\Database\ConnectionInterface;
use WorkPlanner\Contracts\Http\RequestInterface;
use WorkPlanner\Contracts\Http\ResponseInterface;
use WorkPlanner\Contracts\SessionInterface;
use WorkPlanner\Contracts\View\ViewFactoryInterface;

final class HostBridgeRegistry
{
    public function request(RequestInterface $adapter): void
    {
        ServiceContainer::set(RequestInterface::class, $adapter);
    }

    public function response(ResponseInterface $adapter): void
    {
        ServiceContainer::set(ResponseInterface::class, $adapter);
    }

    public function session(SessionInterface $adapter): void
    {
        ServiceContainer::set(SessionInterface::class, $adapter);
    }

    public function connection(ConnectionInterface $adapter): void
    {
        ServiceContainer::set(ConnectionInterface::class, $adapter);
    }

    public function views(ViewFactoryInterface $adapter): void
    {
        ServiceContainer::set(ViewFactoryInterface::class, $adapter);
    }

    public function authorization(AuthorizationInterface $adapter): void
    {
        ServiceContainer::set(AuthorizationInterface::class, $adapter);
    }

    public function csrf(CsrfInterface $adapter): void
    {
        ServiceContainer::set(CsrfInterface::class, $adapter);
    }
}
