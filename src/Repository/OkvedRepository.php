<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Okved;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Okved>
 */
class OkvedRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Okved::class);
    }

    public function findByCode(string $code): ?Okved
    {
        return $this->findOneBy(['code' => $code]);
    }
}
