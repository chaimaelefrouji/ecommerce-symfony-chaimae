<?php

namespace App\Model;

class Cart
{
    private array $items = [];

    public function getItems(): array
    {
        return $this->items;
    }

    public function addItem(CartItem $item): void
    {
        $productId = $item->getProduct()->getId();
        if (isset($this->items[$productId])) {
            $existingItem = $this->items[$productId];
            $existingItem->setQuantity($existingItem->getQuantity() + $item->getQuantity());
        } else {
            $this->items[$productId] = $item;
        }
    }

    public function removeItem(int $productId): void
    {
        unset($this->items[$productId]);
    }

    public function getTotal(): float
    {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item->getTotal();
        }
        return $total;
    }
}
