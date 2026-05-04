<?php

namespace App\Controller;

use App\Entity\Video;
use App\Repository\TitleRepository;
use App\Repository\VideoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
class VideoController extends AbstractController
{
    #[Route('/videos/{id}', name: 'api_videos_show', methods: ['GET'])]
    public function show(string $id, VideoRepository $repo): JsonResponse
    {
        $video = $repo->find($id);

        if (!$video) {
            return $this->json(['error' => 'Not found'], 404);
        }

        return $this->json($video->toArray());
    }

    #[Route('/videos/bulk', name: 'api_videos_bulk', methods: ['POST'])]
    public function bulk(Request $request, EntityManagerInterface $em, VideoRepository $videoRepo, TitleRepository $titleRepo): JsonResponse
    {
        $items = json_decode($request->getContent(), true) ?? [];

        if (!array_is_list($items) || count($items) === 0) {
            return $this->json(['error' => 'Expected a non-empty JSON array'], 422);
        }

        $created = [];
        $required = ['title_id', 'name', 'episode_number', 'duration', 'description', 'video_url'];

        foreach ($items as $index => $data) {
            foreach ($required as $field) {
                if (!isset($data[$field]) || $data[$field] === '') {
                    return $this->json(['error' => "Item $index: field \"$field\" is required"], 422);
                }
            }

            $title = $titleRepo->find($data['title_id']);
            if (!$title) {
                return $this->json(['error' => "Item $index: title \"{$data['title_id']}\" not found"], 404);
            }

            $video = (new Video())
                ->setTitle($title)
                ->setName($data['name'])
                ->setEpisodeNumber((int) $data['episode_number'])
                ->setDuration((int) $data['duration'])
                ->setDescription($data['description'])
                ->setVideoUrl($data['video_url']);

            $em->persist($video);
            $created[] = $video;
        }

        $em->flush();

        return $this->json(array_map(fn($v) => $v->toArray(), $created), 201);
    }

    #[Route('/videos', name: 'api_videos_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em, VideoRepository $videoRepo, TitleRepository $titleRepo): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $required = ['title_id', 'name', 'episode_number', 'duration', 'description', 'video_url'];
        foreach ($required as $field) {
            if (!isset($data[$field]) || $data[$field] === '') {
                return $this->json(['error' => "Field \"$field\" is required"], 422);
            }
        }

        $title = $titleRepo->find($data['title_id']);
        if (!$title) {
            return $this->json(['error' => 'Title not found'], 404);
        }

        $video = (new Video())
            ->setTitle($title)
            ->setName($data['name'])
            ->setEpisodeNumber((int) $data['episode_number'])
            ->setDuration((int) $data['duration'])
            ->setDescription($data['description'])
            ->setVideoUrl($data['video_url']);

        $em->persist($video);
        $em->flush();

        return $this->json($video->toArray(), 201);
    }

    #[Route('/videos/{id}', name: 'api_videos_update', methods: ['PUT'])]
    public function update(string $id, Request $request, EntityManagerInterface $em, VideoRepository $videoRepo, TitleRepository $titleRepo): JsonResponse
    {
        $video = $videoRepo->find($id);

        if (!$video) {
            return $this->json(['error' => 'Not found'], 404);
        }

        $data = json_decode($request->getContent(), true) ?? [];

        if (!empty($data['title_id'])) {
            $title = $titleRepo->find($data['title_id']);
            if (!$title) {
                return $this->json(['error' => 'Title not found'], 404);
            }
            $video->setTitle($title);
        }

        if (!empty($data['name']))           $video->setName($data['name']);
        if (isset($data['episode_number']))  $video->setEpisodeNumber((int) $data['episode_number']);
        if (isset($data['duration']))        $video->setDuration((int) $data['duration']);
        if (!empty($data['description']))    $video->setDescription($data['description']);
        if (!empty($data['video_url']))      $video->setVideoUrl($data['video_url']);

        $em->flush();

        return $this->json($video->toArray());
    }

    #[Route('/videos/{id}', name: 'api_videos_delete', methods: ['DELETE'])]
    public function delete(string $id, EntityManagerInterface $em, VideoRepository $repo): JsonResponse
    {
        $video = $repo->find($id);

        if (!$video) {
            return $this->json(['error' => 'Not found'], 404);
        }

        $em->remove($video);
        $em->flush();

        return $this->json(null, 204);
    }
}
