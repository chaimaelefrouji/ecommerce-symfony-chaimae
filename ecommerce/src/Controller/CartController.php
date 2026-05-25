<?php

namespace App\Controller;

use App\Model\CartItem;
use App\Repository\ProductRepository;
use App\Service\Cart\CartHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CartController extends AbstractController
{
    #[Route('/cart', name: 'app_cart')]
    public function index(CartHandler $cartHandler): Response
    {
        return $this->render('cart/index.html.twig', [
            'cart' => $cartHandler->getCart(),
        ]);
    }

    #[Route('/cart/add/{id}', name: 'app_cart_add', methods: ['POST', 'GET'])]
    public function add(int $id, Request $request, ProductRepository $productRepository, CartHandler $cartHandler): Response
    {
        $product = $productRepository->find($id);
        if (!$product) {
            throw $this->createNotFoundException('Product not found');
        }

        $quantity = $request->request->get('quantity', 1);
        $cartItem = new CartItem($product, (int) $quantity);
        $cartHandler->handleAdd($cartItem);

        $this->addFlash('success', 'Product added to cart!');

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/remove/{id}', name: 'app_cart_remove')]
    public function remove(int $id, CartHandler $cartHandler): Response
    {
        $cartHandler->handleRemove($id);
        $this->addFlash('info', 'Product removed from cart.');

        return $this->redirectToRoute('app_cart');
    }
}
