<?php

namespace App\Controller;

use App\Entity\Produit;
use App\Form\ProduitForm;
use App\Repository\ProduitRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/pharmacien/produit')]
final class PharmacienProduitController extends AbstractController
{
    #[Route(name: 'pharmacien_produit_index', methods: ['GET'])]
    public function index(Request $request, ProduitRepository $produitRepository): Response
{
    $user = $this->getUser();

    // Supposons que chaque pharmacien est lié à une pharmacie via son email
    // On récupère sa pharmacie (ex : par jointure si Pharmacie a un champ "user")
    // Sinon on filtre juste tous les produits

    $query = $request->query->get('q');

    $qb = $produitRepository->createQueryBuilder('p')
        ->leftJoin('p.pharmacie', 'ph')
        ->addSelect('ph');

    if ($query) {
        $qb->where('p.Nom_produit LIKE :query')
           ->orWhere('p.Categorie LIKE :query')
           ->setParameter('query', '%' . $query . '%');
    }

    $produits = $qb->getQuery()->getResult();

    return $this->render('pharmacien_produit/index.html.twig', [
        'produits' => $produits,
    ]);
}

    #[Route('/new', name: 'pharmacien_produit_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $produit = new Produit();
        $form = $this->createForm(ProduitForm::class, $produit);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($produit);
            $entityManager->flush();

            return $this->redirectToRoute('pharmacien_produit_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('pharmacien_produit/new.html.twig', [
            'produit' => $produit,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_pharmacien_produit_show', methods: ['GET'])]
    public function show(Produit $produit): Response
    {
        return $this->render('pharmacien_produit/show.html.twig', [
            'produit' => $produit,
        ]);
    }

    #[Route('/{id}/edit', name: 'pharmacien_produit_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Produit $produit, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ProduitForm::class, $produit);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('pharmacien_produit_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('pharmacien_produit/edit.html.twig', [
            'produit' => $produit,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'pharmacien_produit_delete', methods: ['POST'])]
    public function delete(Request $request, Produit $produit, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$produit->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($produit);
            $entityManager->flush();
        }

        return $this->redirectToRoute('pharmacien_produit_index', [], Response::HTTP_SEE_OTHER);
    }
}
