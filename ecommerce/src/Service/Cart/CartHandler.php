<?php

namespace App\Service\Cart;

use App\Model\Cart;
use App\Model\CartItem;

class CartHandler
{
    public function __construct(
        private CartInterface $cartStrategy
    ) {}

    public function handleAdd(CartItem $item): Cart
    {
        $cart = $this->cartStrategy->getCart();
        return $this->cartStrategy->add($item, $cart);
    }

    public function handleRemove(int $productId): Cart
    {
        $cart = $this->cartStrategy->getCart();
        return $this->cartStrategy->remove($productId, $cart);
    }

    public function getCart(): Cart
    {
        return $this->cartStrategy->getCart();
    }

    public function clear(): void
    {
        $this->cartStrategy->clearCart();
    }
}
