<?php

namespace App\DataFixtures;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\Product;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        // Create Users
        $users = [];
        for ($i = 0; $i < 10; $i++) {
            $user = new User();
            $user->setName($faker->name);
            $user->setEmail($faker->email);
            $user->setActive($faker->boolean(80));
            $manager->persist($user);
            $users[] = $user;
        }

        // Create Products
        $products = [];
        for ($i = 0; $i < 20; $i++) {
            $product = new Product();
            $product->setName($faker->word);
            $product->setPrice($faker->randomFloat(2, 10, 100));
            $manager->persist($product);
            $products[] = $product;
        }

        // Create Orders
        for ($i = 0; $i < 50; $i++) {
            $order = new Order();
            $order->setUser($faker->randomElement($users));
            $order->setCreatedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeThisYear()));
            $manager->persist($order);

            // Create OrderItems for each Order
            $orderItemsCount = $faker->numberBetween(1, 5);
            for ($j = 0; $j < $orderItemsCount; $j++) {
                $orderItem = new OrderItem();
                $orderItem->setRelatedOrder($order);
                $orderItem->setProduct($faker->randomElement($products));
                $orderItem->setQuantity($faker->numberBetween(1, 10));
                $manager->persist($orderItem);
            }
        }

        $manager->flush();
    }
}
