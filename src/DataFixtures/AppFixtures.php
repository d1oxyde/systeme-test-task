<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Coupon;
use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Money\Money;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $entities = array_merge(
            $this->createProducts(),
            $this->createCoupons()
        );

        foreach ($entities as $entity) {
            $manager->persist($entity);
        }

        $manager->flush();
    }

    private function createProducts(): array
    {
        return [
            new Product('iPhone', Money::EUR(10000)),
            new Product('Наушники', Money::EUR(20)),
            new Product('Чехол', Money::EUR(10)),
        ];
    }

    private function createCoupons(): array
    {
        return [
            new Coupon('P10', 10),
            new Coupon('D15', 15),
            new Coupon('P100', 100),
        ];
    }
}
