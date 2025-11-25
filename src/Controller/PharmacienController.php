<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;

#[IsGranted('ROLE_PHARMACIEN')]
#[Route('/pharmacien')]
final class PharmacienController extends AbstractController
{
    #[Route('/pharmacien', name: 'pharmacien_index')]
    public function index(): Response
    {
        return $this->render('pharmacien/index.html.twig');
    }

}
