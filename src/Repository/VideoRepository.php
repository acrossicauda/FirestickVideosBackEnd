<?php

namespace App\Repository;

use App\Entity\Video;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class VideoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Video::class);
    }

    /** @return Video[] */
    public function findByTitle(string $titleId): array
    {
        return $this->createQueryBuilder('v')
            ->join('v.title', 't')
            ->where('t.id = :titleId')
            ->setParameter('titleId', $titleId)
            ->orderBy('v.episodeNumber', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
