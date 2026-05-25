<?php

namespace App\Service\Order;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\User;
use App\Model\Cart;
use Doctrine\ORM\EntityManagerInterface;

class OrderManager
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {}

    public function createOrder(Cart $cart, User $user, string $shippingAddress): Order
    {
        $order = new Order();
        $order->setUser($user);
        $order->setShippingAddress($shippingAddress);
        $order->setTotalPrice($cart->getTotal());
        $order->setStatus('pending');

        foreach ($cart->getItems() as $cartItem) {
            $productId = $cartItem->getProduct()->getId();

            if (!$productId) {
            throw new \Exception('Product ID is null');
            }

            $product = $this->entityManager
                ->getRepository(\App\Entity\Product::class)
                ->find($productId);

            if (!$product) {
            throw new \Exception('Product not found');
            }

            $orderItem = new OrderItem();
            $orderItem->setProduct($product);
            $orderItem->setQuantity($cartItem->getQuantity());
            $orderItem->setPrice($product->getPrice());

            $order->addOrderItem($orderItem);

            $this->entityManager->persist($orderItem);
        }

        $this->entityManager->persist($order);
        $this->entityManager->flush();

        return $order;
    }
}
