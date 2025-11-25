<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminController extends AbstractController
{
    #[Route('/admin', name: 'admin')]
    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig');
    }

    #[Route('/admin/users', name: 'admin_user_index')]
    public function userList(): Response
    {
        return $this->render('admin/user/index.html.twig');
    }

    #[Route('/admin/pharmacies', name: 'admin_pharmacie_index')]
    public function pharmacies(): Response
    {
        return $this->render('admin/pharmacies/index.html.twig');
    }

    #[Route('/admin/products', name: 'admin_products')]
    public function products(): Response
    {
        return $this->render('admin/products/index.html.twig');
    }


}
