<?php

namespace App\Controller;

use App\Repository\PharmacieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PharmacieController extends AbstractController
{
    // src/Controller/PharmacieController.php

    #[Route('/pharmacies', name: 'app_pharmacies')]
    public function toutes(Request $request, PharmacieRepository $repository): Response
    {
        $query = $request->query->get('q');
        $pharmacies = $repository->search($query, false);

        return $this->render('pharmacie/liste.html.twig', [
            'pharmacies' => $pharmacies,
            'garde' => false
        ]);
    }

    #[Route('/pharmacies/garde', name: 'app_pharmacies_garde')]
    public function garde(Request $request, PharmacieRepository $repository): Response
    {
        $query = $request->query->get('q');
        $pharmacies = $repository->search($query, true);

        return $this->render('pharmacie/liste.html.twig', [
            'pharmacies' => $pharmacies,
            'garde' => true
        ]);
    }


    #[Route('/pharmacies/carte', name: 'pharmacies_map')]
    public function carte(PharmacieRepository $repository): Response
    {
        $pharmacies = $repository->findAll();

        // Extraire les quartiers distincts
        $quartiers = array_unique(array_map(fn($p) => $p->getQuartier(), $pharmacies));

        return $this->render('pharmacie/carte.html.twig', [
            'pharmacies' => $pharmacies,
            'quartiers' => $quartiers,
        ]);
    }


    #[Route('/pharmacies/recherche', name: 'pharmacies_recherche')]
    public function recherche(Request $request, PharmacieRepository $repository): Response
    {
        $terme = $request->query->get('q', '');

        if ($terme) {
            $pharmacies = $repository->createQueryBuilder('p')
                ->where('p.nomPhar LIKE :terme OR p.quartier LIKE :terme')
                ->setParameter('terme', '%' . $terme . '%')
                ->getQuery()
                ->getResult();
        } else {
            $pharmacies = $repository->findAll();
        }

        return $this->render('pharmacie/recherche.html.twig', [
            'pharmacies' => $pharmacies,
            'terme' => $terme,
        ]);
    }




}
