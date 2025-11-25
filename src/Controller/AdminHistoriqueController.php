<?php


namespace App\Controller;

use App\Repository\HistoriqueRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/historiques', name: 'admin_historique_')]
class AdminHistoriqueController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(HistoriqueRepository $repository, Request $request): Response
    {
        $terme = $request->query->get('q');

        $historiques = $terme
            ? $repository->createQueryBuilder('h')
                ->where('h.action LIKE :terme OR h.targetName LIKE :terme OR h.adminEmail LIKE :terme')
                ->setParameter('terme', '%' . $terme . '%')
                ->orderBy('h.createdAt', 'DESC')
                ->getQuery()
                ->getResult()
            : $repository->findBy([], ['createdAt' => 'DESC']);

        return $this->render('admin_historique/index.html.twig', [
            'historiques' => $historiques,
            'terme' => $terme
        ]);
    }
}

