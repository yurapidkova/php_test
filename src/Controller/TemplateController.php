<?php

namespace App\Controller;

use App\Entity\Category;
use App\Entity\Template;
use App\Repository\CategoryRepository;
use App\Repository\TemplateRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/templates')]
class TemplateController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly TemplateRepository $templateRepository,
        private readonly SerializerInterface $serializer,
        private readonly ValidatorInterface $validator,
        private readonly CategoryRepository $categoryRepository
    ) {
    }

    #[Route('', name: 'template_list', methods: ['GET'])]
    public function list(): Response
    {
        $templates = $this->templateRepository->findAll();
        return $this->json($templates, Response::HTTP_OK, [], ['groups' => 'template_read']);
    }

    #[Route('/{id}', name: 'template_show', methods: ['GET'])]
    public function show(Template $template): Response
    {
        return $this->json($template, Response::HTTP_OK, [], ['groups' => 'template_read']);
    }

    #[Route('', name: 'template_create', methods: ['POST'])]
    public function create(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);

        $category = $data['category'] ?? null;
        if (!$category) {
            return $this->json(['error' => 'Category is missing.'], Response::HTTP_BAD_REQUEST);
        }

        /**
         * @var Category $category
         */
        $category = $this->categoryRepository->find($category);

        if (!$category) {
            return $this->json(['error' => 'Category not found.'], Response::HTTP_NOT_FOUND);
        }

        $template = new Template();
        $template->setName($data['name'] ?? null);
        $template->setDisplayName($data['displayName'] ?? null);
        $template->setPreview($data['preview'] ?? []);
        $template->setTemplateData($data['templateData'] ?? []);
        $template->setCategory($category);

        $errors = $this->validator->validate($template);
        if (count($errors) > 0) {
            return $this->json($errors, Response::HTTP_BAD_REQUEST);
        }

        $this->em->persist($template);
        $this->em->flush();

        return $this->json($template, Response::HTTP_CREATED, [], ['groups' => 'template_read']);
    }


    #[Route('/{id}', name: 'template_update', methods: ['PATCH'])]
    public function update(Request $request, Template $template): Response
    {
        $this->serializer->deserialize(
            $request->getContent(),
            Template::class,
            'json',
            [
                AbstractNormalizer::OBJECT_TO_POPULATE => $template,
                'groups' => 'template_write'
            ]
        );

        $errors = $this->validator->validate($template);
        if (count($errors) > 0) {
            return $this->json($errors, Response::HTTP_BAD_REQUEST);
        }

        $this->em->flush();

        return $this->json($template, Response::HTTP_OK, [], ['groups' => 'template_read']);
    }

    #[Route('/{id}', name: 'template_delete', methods: ['DELETE'])]
    public function delete(Template $template): Response
    {
        $this->em->remove($template);
        $this->em->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}