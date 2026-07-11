<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Product extends Entity
{
    protected $casts   = [
        'id'        => 'integer',
        'price'     => 'float',
        'stock'     => 'integer',
        'status'    => 'boolean',
    ]; 

    public function isInStock(): bool{
        return $this->stock > 0;

    }

    public function getFormattedPrice(): string
    {
        return number_format($this->price,2) . ' ₺';

    }

    public function decreaseStock(int $amount):static
    {
        if($amount > $this->stock)
            {
                throw new \InvalidArgumentException('Stokta yeterli ürün yok.');
            }

        $this->stock = $this->stock - $amount;

        return $this;
    }

    public function getUrl(): string
{
    return '/product/' . $this->slug;
}
}
