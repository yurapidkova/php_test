<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Template;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture  implements FixtureGroupInterface
{
    public static function getGroups(): array
    {
        return ['predefined'];
    }

    public function load(ObjectManager $manager): void
    {
        $category1 = new Category();
        $category1->setName('Cartoon');
        $category1->setDisplayName('Cartoon');

        $template1 = new Template();
        $template1->setName('Starter pack');
        $template1->setDisplayName('Starter pack');
        $template1->setCategory($category1);
        $template1->setPreview([
            'aspectRatio' => 0.75,
            'imageURL' => 'https://stage-cdn.example.com/image-to-image/templates/starter_pack_queen_3x4_v2.png',
        ]);
        $template1->setTemplateData([
            'aiFilter' => [
                'aiFilter' => [
                    'userPrompt' => [
                        'inputFields' => [
                            [
                                'id' => '682b2f1d3708a23de50b7401',
                                'analyticsValue' => 'Your name or profession',
                                'placeholder' => 'Sofi',
                                'type' => 'textField',
                                'caption' => 'Your name or profession',
                                'maxLength' => 200,
                            ],
                            [
                                'placeholder' => 'Laptop, headphones, book, coffee',
                                'caption' => 'Items that represent you',
                                'type' => 'textView',
                                'analyticsValue' => 'Items that represent you',
                                'maxLength' => 800,
                                'id' => '682b2f1d3708a23de50b7402',
                            ],
                        ],
                        'title' => 'What should be in your Starter Pack?',
                    ],
                ],
            ],
        ]);

        $manager->persist($category1);
        $manager->persist($template1);

        $category2 = new Category();
        $category2->setName('Business');
        $category2->setDisplayName('Business');

        $template2 = new Template();
        $template2->setName('SMEG Blender');
        $template2->setDisplayName('SMEG Blender');
        $template2->setCategory($category2);
        $template2->setPreview([
            'videoURL' => 'https://stage-cdn.example.com/image-to-video/templates/67ebc87f2e0b424d76006d14.mp4',
            'aspectRatio' => 0.5625,
            'imageURL' => 'https://stage-cdn.example.com/image-to-video/templates/68061499eaffe93c4e03ddc8.png',
        ]);
        $template2->setTemplateData([
            'imageToVideo' => [
                'imageToVideo' => [
                    'categoryName' => 'Product Shots',
                    'backgrounds' => [
                        ['name' => 'bg_oranges_01', 'originalImage' => '...', 'previewImage' => '...'],
                        ['name' => 'bg_oranges_02', 'originalImage' => '...', 'previewImage' => '...'],
                    ],
                    'categoryDisplayName' => 'Product shots',
                ],
            ],
        ]);

        $manager->persist($category2);
        $manager->persist($template2);

        $manager->flush();
    }
}