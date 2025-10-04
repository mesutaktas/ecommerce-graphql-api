<?php

namespace App\Infrastructure\Eloquent\Repositories;

use App\Domain\Product\Entities\Product;
use App\Domain\Product\ValueObjects\Price;
use App\Domain\Product\Repositories\ProductRepositoryInterface;
use App\Infrastructure\Eloquent\Models\ProductModel;

class ProductRepository implements ProductRepositoryInterface
{
    public function findById(int $id): ?Product
    {
        $model = ProductModel::find($id);
        
        if (!$model) {
            return null;
        }

        return $this->toEntity($model);
    }

    public function save(Product $product): void
    {
        $data = [
            'name' => $product->getName(),
            'description' => $product->getDescription(),
            'price' => $product->getPrice()->getAmount(),
            'stock' => $product->getStock(),
            'brand' => $product->getBrand(),
            'attributes' => $product->getAttributes(),
        ];

        if ($product->getId()) {
            ProductModel::where('id', $product->getId())->update($data);
        } else {
            $model = ProductModel::create($data);
            $this->setPrivateProperty($product, 'id', $model->id);
        }
    }

    public function delete(Product $product): void
    {
        if ($product->getId()) {
            ProductModel::where('id', $product->getId())->delete();
        }
    }

    public function lockForUpdate(int $id): ?Product
    {
        $model = ProductModel::where('id', $id)->lockForUpdate()->first();
        
        if (!$model) {
            return null;
        }

        return $this->toEntity($model);
    }

    private function toEntity(ProductModel $model): Product
    {
        $price = new Price($model->price);
        
        return Product::fromRepository(
            $model->id,
            $model->name,
            $model->description,
            $price,
            $model->stock,
            $model->brand,
            $model->attributes ?? []
        );
    }

    private function setPrivateProperty($object, string $property, $value): void
    {
        $reflection = new \ReflectionClass($object);
        $property = $reflection->getProperty($property);
        $property->setAccessible(true);
        $property->setValue($object, $value);
    }

    public function create(array $data): Product
    {
        $price = new Price($data['price']);
        
        $product = Product::create(
            $data['name'],
            $data['description'],
            $price,
            $data['stock'],
            $data['brand'],
            $data['attributes'] ?? []
        );

        $this->save($product);
        return $product;
    }

    public function update(Product $product, array $data): Product
    {
        if (!empty($data)) {
            // Update product properties if provided
            if (isset($data['name'])) {
                $this->setPrivateProperty($product, 'name', $data['name']);
            }
            if (isset($data['description'])) {
                $this->setPrivateProperty($product, 'description', $data['description']);
            }
            if (isset($data['price'])) {
                $this->setPrivateProperty($product, 'price', new Price($data['price']));
            }
            if (isset($data['stock'])) {
                $this->setPrivateProperty($product, 'stock', $data['stock']);
            }
            if (isset($data['brand'])) {
                $this->setPrivateProperty($product, 'brand', $data['brand']);
            }
            if (isset($data['attributes'])) {
                $this->setPrivateProperty($product, 'attributes', $data['attributes']);
            }
            
            $this->save($product);
        }
        
        return $product;
    }
}