<?php

namespace App\Service\Cart;

use App\Model\Cart;
use App\Model\CartItem;

interface CartInterface
{
    public function add(CartItem $item, Cart $cart): Cart;
    public function remove(int $productId, Cart $cart): Cart;
    public function getCart(): Cart;
    public function clearCart(): void;
}
