<?php

namespace App\Repository;

use App\Entity\Title;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class TitleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Title::class);
    }

    /** @return Title[] */
    public function findAllActive(): array
    {
        return $this->createQueryBuilder('t')
            ->where('t.active = :active')
            ->setParameter('active', true)
            ->orderBy('t.releaseDate', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /** @return Title[] */
    public function findByCategory(string $slug): array
    {
        return $this->createQueryBuilder('t')
            ->join('t.categories', 'c')
            ->where('c.slug = :slug')
            ->andWhere('t.active = :active')
            ->setParameter('slug', $slug)
            ->setParameter('active', true)
            ->orderBy('t.releaseDate', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
