<?php

namespace App\Controller;

use App\Repository\PharmacieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use App\Repository\ProduitRepository;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;


final class ProduitController extends AbstractController
{
    #[Route('/produits', name: 'app_produits')]
    public function index(Request $request, ProduitRepository $produitRepository): Response
    {
        $query = $request->query->get('q', '');

        $produits = $produitRepository->searchWithPharmacie($request->query->get('q'));

        return $this->render('produit/recherche.html.twig', [
            'produits' => $produits
        ]);
    }

    #[Route('/produits/recherche', name: 'produits_recherche')]
    public function recherche(Request $request, ProduitRepository $repository): Response
    {
        $terme = $request->query->get('q', '');

        if ($terme) {
            $produits = $repository->createQueryBuilder('p')
                ->leftJoin('p.pharmacie', 'ph')
                ->addSelect('ph')
                ->where('p.Nom_produit LIKE :terme OR p.Categorie LIKE :terme OR ph.Nom_phar LIKE :terme')
                ->setParameter('terme', '%' . $terme . '%')
                ->getQuery()
                ->getResult();
        } else {
            $produits = $repository->findAll();
        }

        return $this->render('produit/recherche.html.twig', [
            'produits' => $produits,
            'terme' => $terme,
        ]);
    }

}
