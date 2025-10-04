<?php

namespace App\Application\Core\Interfaces;

interface EventDispatcherInterface
{
    public function dispatch(array $events): void;
}