<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Template;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class RandomFixtures extends Fixture  implements FixtureGroupInterface

{
    public static function getGroups(): array
    {
        return ['random'];
    }

    private const CATEGORY_COUNT = 10;
    private const TEMPLATE_COUNT = 50;

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        $categories = [];

        for ($i = 0; $i < self::CATEGORY_COUNT; $i++) {
            $category = new Category();
            $category->setName($faker->unique()->word);
            $category->setDisplayName($faker->sentence(2));

            $manager->persist($category);
            $categories[] = $category;
        }

        for ($i = 0; $i < self::TEMPLATE_COUNT; $i++) {
            $template = new Template();
            $template->setName($faker->words(3, true));
            $template->setDisplayName($faker->sentence(4));

            $template->setCategory($categories[array_rand($categories)]);

            $template->setPreview([
                'aspectRatio' => $faker->randomFloat(2, 0.5, 2.0),
                'imageURL' => $faker->imageUrl(640, 480, 'cats', true),
            ]);
            $template->setTemplateData([
                'config' => [
                    'param1' => $faker->colorName,
                    'param2' => $faker->boolean,
                ]
            ]);

            $manager->persist($template);
        }
        $manager->flush();
    }
}