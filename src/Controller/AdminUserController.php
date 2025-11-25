<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Historique;
use App\Form\UserForm;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[Route('/admin/users')]
class AdminUserController extends AbstractController
{
    #[Route('/', name: 'admin_user_index')]
    public function index(UserRepository $userRepository): Response
    {
        return $this->render('admin_user/index.html.twig', [
            'users' => $userRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'admin_user_new')]
    public function new(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        $user = new User();
        $form = $this->createForm(UserForm::class, $user);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $user->setPassword($hasher->hashPassword($user, $user->getPassword()));
            $em->persist($user);
            $em->flush();

            $this->logHistorique($em, 'ajout', 'Utilisateur', $user->getEmail(), $this->getUser()?->getUserIdentifier() ?? 'Anonyme');

            return $this->redirectToRoute('admin_user_index');
        }

        return $this->render('admin_user/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_user_edit')]
    public function edit(Request $request, User $user, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        $form = $this->createForm(UserForm::class, $user, [
            'password_required' => false
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            if ($user->getPassword()) {
                $user->setPassword($hasher->hashPassword($user, $user->getPassword()));
            }

            $em->flush();

            $this->logHistorique($em, 'modification', 'Utilisateur', $user->getEmail(), $this->getUser()?->getUserIdentifier() ?? 'Anonyme');

            return $this->redirectToRoute('admin_user_index');
        }

        return $this->render('admin_user/edit.html.twig', [
            'form' => $form,
            'user' => $user
        ]);
    }

    #[Route('/{id}', name: 'admin_user_delete', methods: ['POST'])]
    public function delete(Request $request, User $user, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $user->getId(), $request->request->get('_token'))) {
            $email = $user->getEmail();

            $em->remove($user);
            $em->flush();

            $this->logHistorique($em, 'suppression', 'Utilisateur', $email, $this->getUser()?->getUserIdentifier() ?? 'Anonyme');
        }

        return $this->redirectToRoute('admin_user_index');
    }

    // 🔽 Helper privé pour loguer dans l'entité Historique
    private function logHistorique(EntityManagerInterface $em, string $action, string $type, string $targetName, string $adminEmail): void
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
