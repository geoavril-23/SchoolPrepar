<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/utilisateur')]
class AdminUtilisateurController extends AbstractController
{
    #[Route('/', name: 'admin_utilisateur_index', methods: ['GET'])]
    public function index(UtilisateurRepository $utilisateurRepository): Response
    {
        return $this->render('admin/utilisateur/index.html.twig', [
            'utilisateurs' => $utilisateurRepository->findAll(),
        ]);
    }

    #[Route('/{id}/edit-role', name: 'admin_utilisateur_edit_role', methods: ['POST'])]
    public function editRole(Request $request, Utilisateur $utilisateur, EntityManagerInterface $entityManager): Response
    {
        $role = $request->request->get('role');
        if ($role) {
            $utilisateur->setRoles([$role]);
            $entityManager->flush();
            $this->addFlash('success', 'Rôle mis à jour pour ' . $utilisateur->getEmail());
        }

        return $this->redirectToRoute('admin_utilisateur_index');
    }

    #[Route('/{id}/delete', name: 'admin_utilisateur_delete', methods: ['POST'])]
    public function delete(Request $request, Utilisateur $utilisateur, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$utilisateur->getId(), $request->request->get('_token'))) {
            $entityManager->remove($utilisateur);
            $entityManager->flush();
            $this->addFlash('success', 'Utilisateur supprimé.');
        }

        return $this->redirectToRoute('admin_utilisateur_index');
    }
}
