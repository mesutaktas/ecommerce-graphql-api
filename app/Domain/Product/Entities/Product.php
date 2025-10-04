<?php

namespace App\Domain\Product\Entities;

use App\Domain\Core\Entities\Entity;
use App\Domain\Product\ValueObjects\Price;
use App\Domain\Product\Events\ProductCreated;
use App\Domain\Product\Events\ProductStockUpdated;

class Product extends Entity
{
    private function __construct(
        private ?int $id,
        private string $name,
        private string $description,
        private Price $price,
        private int $stock,
        private string $brand,
        private array $attributes = []
    ) {
        $this->raise(new ProductCreated($this));
    }

    public static function create(
        string $name,
        string $description,
        Price $price,
        int $stock,
        string $brand,
        array $attributes = []
    ): self {
        return new self(null, $name, $description, $price, $stock, $brand, $attributes);
    }

    public static function fromRepository(
        ?int $id,
        string $name,
        string $description,
        Price $price,
        int $stock,
        string $brand,
        array $attributes = []
    ): self {
        $product = new self($id, $name, $description, $price, $stock, $brand, $attributes);
        // Repository'den gelen veriler için event fırlatmıyoruz
        $product->releaseEvents(); // Event'leri temizle
        return $product;
    }

    public function updateStock(int $quantity): void
    {
        if ($this->stock < $quantity) {
            throw new \DomainException('Insufficient stock');
        }

        $this->stock -= $quantity;
        $this->raise(new ProductStockUpdated($this, $quantity));
    }

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getDescription(): string { return $this->description; }
    public function getPrice(): Price { return $this->price; }
    public function getStock(): int { return $this->stock; }
    public function getBrand(): string { return $this->brand; }
    public function getAttributes(): array { return $this->attributes; }
}