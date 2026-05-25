<?php

namespace App\Controller;

use App\Service\Cart\CartHandler;
use App\Service\Order\OrderManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class CheckoutController extends AbstractController
{
    #[Route('/checkout', name: 'app_checkout')]
    public function index(CartHandler $cartHandler): Response
    {
        $cart = $cartHandler->getCart();
        if (empty($cart->getItems())) {
            return $this->redirectToRoute('app_cart');
        }

        return $this->render('checkout/index.html.twig', [
            'cart' => $cart,
            'user' => $this->getUser(),
        ]);
    }

    #[Route('/checkout/confirm', name: 'app_checkout_confirm', methods: ['POST'])]
    public function confirm(Request $request, CartHandler $cartHandler, OrderManager $orderManager): Response
    {
        $cart = $cartHandler->getCart();
        if (empty($cart->getItems())) {
            return $this->redirectToRoute('app_cart');
        }

        $address = $request->request->get('address');
        $city = $request->request->get('city');
        $fullAddress = $address . ', ' . $city;

        $order = $orderManager->createOrder($cart, $this->getUser(), $fullAddress);

        $cartHandler->clear();

        $this->addFlash('success', 'Your order has been placed successfully! Order ID: #' . $order->getId());

        return $this->redirectToRoute('app_home');
    }
}
