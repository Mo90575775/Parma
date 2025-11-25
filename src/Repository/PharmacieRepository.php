<?php

namespace App\Repository;

use App\Entity\Pharmacie;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Pharmacie>
 */
class PharmacieRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Pharmacie::class);
    }

    //    /**
    //     * @return Pharmacie[] Returns an array of Pharmacie objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('p.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Pharmacie
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function search(?string $term, bool $onlyGarde = false): array
    {
        $qb = $this->createQueryBuilder('p');

        if ($term) {
            $qb->andWhere('p.Nom_phar LIKE :term OR p.Adresse_phar LIKE :term OR p.Quartier LIKE :term OR p.Ville LIKE :term')
                ->setParameter('term', '%' . $term . '%');
        }

        if ($onlyGarde) {
            $qb->andWhere('p.Garde = true');
        }

        return $qb->getQuery()->getResult();
    }

}
