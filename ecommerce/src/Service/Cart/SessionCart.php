<?php

namespace App\Service\Cart;

use App\Model\Cart;
use App\Model\CartItem;
use Symfony\Component\HttpFoundation\RequestStack;

class SessionCart implements CartInterface
{
    private const CART_KEY = 'shopping_cart';

    public function __construct(
        private RequestStack $requestStack
    ) {}

    public function add(CartItem $item, Cart $cart): Cart
    {
        $cart->addItem($item);
        $this->saveCart($cart);
        return $cart;
    }

    public function remove(int $productId, Cart $cart): Cart
    {
        $cart->removeItem($productId);
        $this->saveCart($cart);
        return $cart;
    }

    public function getCart(): Cart
    {
        $session = $this->requestStack->getSession();
        return $session->get(self::CART_KEY, new Cart());
    }

    public function clearCart(): void
    {
        $session = $this->requestStack->getSession();
        $session->remove(self::CART_KEY);
    }

    private function saveCart(Cart $cart): void
    {
        $session = $this->requestStack->getSession();
        $session->set(self::CART_KEY, $cart);
    }
}
