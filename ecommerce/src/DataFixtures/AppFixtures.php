<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        $user = new User();
        $user->setEmail('user@example.com');
        $user->setFullName('John Doe');
        $user->setAddress('123 Symfony Street');
        $user->setCity('Paris');
        $user->setPassword($this->passwordHasher->hashPassword($user, 'password'));
        $manager->persist($user);
        $categoriesData = [
            'Electronics' => 'electronics',
            'Fashion' => 'fashion',
            'Home & Garden' => 'home-garden',
            'Sports & Fitness' => 'sports',
            'Books' => 'books',
            'Beauty & Health' => 'beauty',
        ];

        $categories = [];
        foreach ($categoriesData as $name => $slug) {
            $category = new Category();
            $category->setName($name);
            $category->setSlug($slug);
            $category->setDescription("Explore our wide range of $name products.");
            $manager->persist($category);
            $categories[$slug] = $category;
        }

        $productsData = [
            [
                'name' => 'Wireless Headphones',
                'description' => 'Experience premium sound quality with our wireless headphones. Featuring advanced noise cancellation technology...',
                'price' => 79.99,
                'sku' => 'WH-2024-001',
                'category' => 'electronics',
                'image' => 'airbod.png'
            ],
            [
                'name' => 'Classic Leather Jacket',
                'description' => 'A timeless classic. High-quality leather jacket for any occasion.',
                'price' => 149.99,
                'sku' => 'LJ-2024-002',
                'category' => 'fashion',
                'image' => 'item.png'
            ],
            [
                'name' => 'Wireless Mouse',
                'description' => 'Ergonomic wireless mouse with high precision sensor.',
                'price' => 29.99,
                'sku' => 'MS-2024-007',
                'category' => 'electronics',
                'image' => 'mouse.png'
            ],
            [
                'name' => 'Smart Plant Sensor',
                'description' => 'Monitor your plants health from your smartphone.',
                'price' => 34.99,
                'sku' => 'SP-2024-003',
                'category' => 'home-garden',
                'image' => 'item.png'
            ],
            [
                'name' => 'Yoga Mat Premium',
                'description' => 'Non-slip premium yoga mat for your daily practice.',
                'price' => 29.99,
                'sku' => 'YM-2024-004',
                'category' => 'sports',
                'image' => 'item.png'
            ],
            [
                'name' => 'Bluetooth Speaker',
                'description' => 'Portable bluetooth speaker with amazing bass.',
                'price' => 59.99,
                'sku' => 'BS-2024-005',
                'category' => 'electronics',
                'image' => 'item.png'
            ],
            [
                'name' => 'Web Development Guide',
                'description' => 'The ultimate guide to modern web development.',
                'price' => 24.99,
                'sku' => 'BK-2024-006',
                'category' => 'books',
                'image' => 'item.png'
            ],
        ];

        foreach ($productsData as $p) {
            $product = new Product();
            $product->setName($p['name']);
            $product->setDescription($p['description']);
            $product->setPrice($p['price']);
            $product->setSku($p['sku']);
            $product->setCategory($categories[$p['category']]);
            $product->setImage($p['image']);
            $manager->persist($product);
        }

        $manager->flush();
    }
}
