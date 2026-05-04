<?php

namespace App\Controller;

use App\Entity\Title;
use App\Repository\CategoryRepository;
use App\Repository\TitleRepository;
use App\Repository\VideoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
class TitleController extends AbstractController
{
    #[Route('/titles', name: 'api_titles_list', methods: ['GET'])]
    public function list(TitleRepository $repo): JsonResponse
    {
        return $this->json(array_map(fn($t) => $t->toArray(), $repo->findAllActive()));
    }

    #[Route('/titles/{id}', name: 'api_titles_show', methods: ['GET'])]
    public function show(string $id, TitleRepository $repo): JsonResponse
    {
        $title = $repo->find($id);

        if (!$title) {
            return $this->json(['error' => 'Not found'], 404);
        }

        return $this->json($title->toArray());
    }

    #[Route('/titles/{id}/videos', name: 'api_titles_videos', methods: ['GET'])]
    public function videos(string $id, TitleRepository $titleRepo, VideoRepository $videoRepo): JsonResponse
    {
        if (!$titleRepo->find($id)) {
            return $this->json(['error' => 'Not found'], 404);
        }

        return $this->json(array_map(fn($v) => $v->toArray(), $videoRepo->findByTitle($id)));
    }

    #[Route('/titles', name: 'api_titles_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em, TitleRepository $titleRepo, CategoryRepository $categoryRepo): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $required = ['name', 'description', 'cover', 'hero', 'release_date', 'type'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return $this->json(['error' => "Field \"$field\" is required"], 422);
            }
        }

        $title = (new Title())
            ->setName($data['name'])
            ->setDescription($data['description'])
            ->setCover($data['cover'])
            ->setHero($data['hero'])
            ->setReleaseDate(new \DateTime($data['release_date']))
            ->setActive($data['active'] ?? true)
            ->setType($data['type']);

        foreach ($data['categories'] ?? [] as $slug) {
            $category = $categoryRepo->find($slug);
            if ($category) {
                $title->getCategories()->add($category);
            }
        }

        $em->persist($title);
        $em->flush();

        return $this->json($title->toArray(), 201);
    }

    #[Route('/titles/{id}', name: 'api_titles_update', methods: ['PUT'])]
    public function update(string $id, Request $request, EntityManagerInterface $em, TitleRepository $titleRepo, CategoryRepository $categoryRepo): JsonResponse
    {
        $title = $titleRepo->find($id);

        if (!$title) {
            return $this->json(['error' => 'Not found'], 404);
        }

        $data = json_decode($request->getContent(), true) ?? [];

        if (!empty($data['name']))         $title->setName($data['name']);
        if (!empty($data['description']))  $title->setDescription($data['description']);
        if (!empty($data['cover']))        $title->setCover($data['cover']);
        if (!empty($data['hero']))         $title->setHero($data['hero']);
        if (!empty($data['release_date'])) $title->setReleaseDate(new \DateTime($data['release_date']));
        if (!empty($data['type']))         $title->setType($data['type']);
        if (isset($data['active']))        $title->setActive((bool) $data['active']);

        if (isset($data['categories'])) {
            $title->getCategories()->clear();
            foreach ($data['categories'] as $slug) {
                $category = $categoryRepo->find($slug);
                if ($category) {
                    $title->getCategories()->add($category);
                }
            }
        }

        $em->flush();

        return $this->json($title->toArray());
    }

    #[Route('/titles/{id}', name: 'api_titles_delete', methods: ['DELETE'])]
    public function delete(string $id, EntityManagerInterface $em, TitleRepository $repo): JsonResponse
    {
        $title = $repo->find($id);

        if (!$title) {
            return $this->json(['error' => 'Not found'], 404);
        }

        $em->remove($title);
        $em->flush();

        return $this->json(null, 204);
    }
}
