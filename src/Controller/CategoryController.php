<?php

namespace App\Controller;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Validator\Validator\ValidatorInterface;


#[Route('/api/categories')]
class CategoryController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly CategoryRepository     $categoryRepository,
        private readonly SerializerInterface    $serializer,
        private readonly ValidatorInterface     $validator
    )
    {
    }

    #[Route('', name: 'category_list', methods: ['GET'])]
    public function list(): Response
    {
        $categories = $this->categoryRepository->findAll();
        return $this->json(
            $categories,
            Response::HTTP_OK,
            [],
            [
                'groups' => 'category_read'
            ]
        );
    }

    #[Route('/{id}', name: 'category_show', methods: ['GET'])]
    public function show(Category $category): Response
    {
        return $this->json(
            $category,
            Response::HTTP_OK,
            [],
            ['groups' => 'category_read']
        );
    }

    #[Route('', name: 'category_create', methods: ['POST'])]
    public function create(Request $request): Response
    {
        $category = $this->serializer->deserialize($request->getContent(), Category::class, 'json');

        $errors = $this->validator->validate($category);
        if (count($errors) > 0) {
            return $this->json($errors, Response::HTTP_BAD_REQUEST);
        }

        $this->em->persist($category);
        $this->em->flush();

        return $this->json($category, Response::HTTP_CREATED, [], ['attributes' => ['id', 'name', 'displayName']]);
    }

    #[Route('/{id}', name: 'category_update', methods: ['PATCH'])]
    public function update(Request $request, Category $category): Response
    {
        $this->serializer->deserialize(
            $request->getContent(),
            Category::class,
            'json',
            [AbstractNormalizer::GROUPS => 'category_write', 'object_to_populate' => $category]
        );

        $errors = $this->validator->validate($category);
        if (count($errors) > 0) {
            return $this->json($errors, Response::HTTP_BAD_REQUEST);
        }

        $this->em->flush();

        return $this->json($category, Response::HTTP_OK, [], ['attributes' => ['id', 'name', 'displayName']]);
    }

    #[Route('/{id}', name: 'category_delete', methods: ['DELETE'])]
    public function delete(Category $category): Response
    {
//        if (!$category->getTemplates()->isEmpty()) {
//            return new JsonResponse(
//                ['error' => 'Cannot delete category with associated templates.'],
//                Response::HTTP_BAD_REQUEST
//            );
//        }

        $this->em->remove($category);
        $this->em->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}