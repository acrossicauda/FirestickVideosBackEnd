<?php

namespace App\Controller;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use App\Repository\TitleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
class CategoryController extends AbstractController
{
    #[Route('/categories', name: 'api_categories_list', methods: ['GET'])]
    public function list(CategoryRepository $repo): JsonResponse
    {
        return $this->json(array_map(fn($c) => $c->toArray(), $repo->findAll()));
    }

    #[Route('/categories/{slug}/titles', name: 'api_categories_titles', methods: ['GET'])]
    public function titles(string $slug, TitleRepository $repo): JsonResponse
    {
        return $this->json(array_map(fn($t) => $t->toArray(), $repo->findByCategory($slug)));
    }

    #[Route('/categories', name: 'api_categories_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em, CategoryRepository $repo): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        if (empty($data['slug']) || empty($data['name'])) {
            return $this->json(['error' => 'Fields "slug" and "name" are required'], 422);
        }

        if ($repo->find($data['slug'])) {
            return $this->json(['error' => 'Category already exists'], 409);
        }

        $category = (new Category())
            ->setSlug($data['slug'])
            ->setName($data['name']);

        $em->persist($category);
        $em->flush();

        return $this->json($category->toArray(), 201);
    }

    #[Route('/categories/{slug}', name: 'api_categories_update', methods: ['PUT'])]
    public function update(string $slug, Request $request, EntityManagerInterface $em, CategoryRepository $repo): JsonResponse
    {
        $category = $repo->find($slug);

        if (!$category) {
            return $this->json(['error' => 'Not found'], 404);
        }

        $data = json_decode($request->getContent(), true) ?? [];

        if (!empty($data['name'])) {
            $category->setName($data['name']);
        }

        $em->flush();

        return $this->json($category->toArray());
    }

    #[Route('/categories/{slug}', name: 'api_categories_delete', methods: ['DELETE'])]
    public function delete(string $slug, EntityManagerInterface $em, CategoryRepository $repo): JsonResponse
    {
        $category = $repo->find($slug);

        if (!$category) {
            return $this->json(['error' => 'Not found'], 404);
        }

        $em->remove($category);
        $em->flush();

        return $this->json(null, 204);
    }
}
