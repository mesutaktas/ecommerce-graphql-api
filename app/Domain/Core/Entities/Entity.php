<?php

namespace App\Domain\Core\Entities;

abstract class Entity
{
    private array $events = [];

    abstract public function getId();
    
    public function equals(self $other): bool
    {
        return $this->getId() === $other->getId();
    }

    protected function raise(object $event): void
    {
        $this->events[] = $event;
    }

    public function releaseEvents(): array
    {
        $events = $this->events;
        $this->events = [];
        return $events;
    }
}