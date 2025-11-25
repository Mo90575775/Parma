<?php

namespace App\Repository;

use App\Entity\Produit;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Produit>
 */
class ProduitRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Produit::class);
    }

    public function searchWithPharmacie($motCle)
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.pharmacie', 'ph')
            ->addSelect('ph')
            ->where('p.Nom_produit LIKE :motcle')
            ->setParameter('motcle', '%' . $motCle . '%')
            ->getQuery()
            ->getResult();

    }
}
