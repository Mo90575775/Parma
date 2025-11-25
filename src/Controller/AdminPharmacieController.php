<?php

namespace App\Controller;

use App\Entity\Pharmacie;
use App\Entity\Historique;
use App\Form\PharmacieForm;
use App\Form\ImportPharmacieType;
use App\Repository\PharmacieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/pharmacies', name: 'admin_pharmacie_')]
class AdminPharmacieController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(PharmacieRepository $pharmacieRepository, Request $request): Response
    {
        $terme = $request->query->get('q');

        if ($terme) {
            $pharmacies = $pharmacieRepository->createQueryBuilder('p')
                ->where('p.Nom_phar LIKE :term OR p.Ville LIKE :term OR p.Quartier LIKE :term')
                ->setParameter('term', '%' . $terme . '%')
                ->getQuery()
                ->getResult();
        } else {
            $pharmacies = $pharmacieRepository->findAll();
        }

        return $this->render('admin_pharmacie/index.html.twig', [
            'pharmacies' => $pharmacies,
        ]);
    }

    #[Route('/ajouter', name: 'new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $pharmacie = new Pharmacie();
        $form = $this->createForm(PharmacieForm::class, $pharmacie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($pharmacie);
            $em->flush();

            $this->logHistorique(
                $em,
                'ajout',
                'Pharmacie',
                $pharmacie->getNomPhar(),
                $this->getUser()?->getUserIdentifier() ?? 'Anonyme'
            );

            return $this->redirectToRoute('admin_pharmacie_index');
        }

        return $this->render('admin_pharmacie/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'show')]
    public function show(Pharmacie $pharmacie): Response
    {
        return $this->render('admin_pharmacie/show.html.twig', [
            'pharmacie' => $pharmacie,
        ]);
    }

    #[Route('/{id}/modifier', name: 'edit')]
    public function edit(Pharmacie $pharmacie, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(PharmacieForm::class, $pharmacie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->logHistorique(
                $em,
                'modification',
                'Pharmacie',
                $pharmacie->getNomPhar(),
                $this->getUser()?->getUserIdentifier() ?? 'Anonyme'
            );

            return $this->redirectToRoute('admin_pharmacie_index');
        }

        return $this->render('admin_pharmacie/edit.html.twig', [
            'form' => $form->createView(),
            'pharmacie' => $pharmacie,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'delete', methods: ['POST'])]
public function delete(Pharmacie $pharmacie, Request $request, EntityManagerInterface $em): Response
{
    if ($this->isCsrfTokenValid('delete' . $pharmacie->getId(), $request->request->get('_token'))) {
        try {
            $nom = $pharmacie->getNomPhar();
            $em->remove($pharmacie);
            $em->flush();

            $this->logHistorique(
                $em,
                'suppression',
                'Pharmacie',
                $nom,
                $this->getUser()?->getUserIdentifier() ?? 'Anonyme'
            );

            $this->addFlash('success', '✅ Pharmacie supprimée avec succès.');
        } catch (ForeignKeyConstraintViolationException $e) {
            $this->addFlash('danger', '❌ Cette pharmacie ne peut pas être supprimée car elle contient encore des produits.');
        }
    }

    return $this->redirectToRoute('admin_pharmacie_index');
}

    #[Route('/import', name: 'import')]
    public function import(Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(ImportPharmacieType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $fichier = $form->get('fichier')->getData();

            if ($fichier) {
                $handle = fopen($fichier->getPathname(), 'r');
                fgetcsv($handle, 1000, ',');

                while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                    $pharmacie = new Pharmacie();
                    $pharmacie->setNomPhar($data[0] ?? '');
                    $pharmacie->setAdressePhar($data[1] ?? '');
                    $pharmacie->setTelephone((int)($data[2] ?? 0));
                    $pharmacie->setQuartier($data[3] ?? '');
                    $pharmacie->setVille($data[4] ?? '');
                    $pharmacie->setGarde((bool)($data[7] ?? false));

                    $em->persist($pharmacie);
                }

                fclose($handle);
                $em->flush();

                $this->addFlash('success', '✅ Pharmacies importées avec succès.');
                return $this->redirectToRoute('admin_pharmacie_index');
            }
        }

        return $this->render('admin_pharmacie/import.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    private function logHistorique(EntityManagerInterface $em, string $action, string $type, string $targetName, ?string $adminEmail)
    {
        $historique = new Historique();
        $historique->setAction($action);
        $historique->setType($type);
        $historique->setTargetName($targetName);
        $historique->setAdminEmail($adminEmail);
        $historique->setCreatedAt(new \DateTime());

        $em->persist($historique);
        $em->flush();
    }
}
