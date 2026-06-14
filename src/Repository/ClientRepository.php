<?php

namespace App\Repository;

use App\Entity\Client;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Client>
 */
class ClientRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Client::class);
    }

    /**
     * @return Client[]
     */
    public function searchByTerm(?string $term): array
    {
        $queryBuilder = $this->createQueryBuilder('c')
            ->orderBy('c.createdAt', 'DESC');

        $term = trim((string) $term);

        if ($term !== '') {
            $queryBuilder
                ->andWhere(
                    'LOWER(c.name) LIKE :term 
                    OR LOWER(c.email) LIKE :term 
                    OR LOWER(c.companyName) LIKE :term
                    OR LOWER(c.status) LIKE :term'
                )
                ->setParameter('term', '%' . mb_strtolower($term) . '%');
        }

        return $queryBuilder
            ->getQuery()
            ->getResult();
    }
}