<?php

namespace App\Infrastructure\Core\Services;

use App\Application\Core\Interfaces\EventDispatcherInterface;
use Illuminate\Contracts\Events\Dispatcher;

class LaravelEventDispatcher implements EventDispatcherInterface
{
    public function __construct(private Dispatcher $dispatcher) {}

    public function dispatch(array $events): void
    {
        foreach ($events as $event) {
            $this->dispatcher->dispatch($event);
        }
    }
}