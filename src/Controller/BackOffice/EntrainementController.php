<?php

namespace App\Controller\BackOffice;

use App\Entity\Entrainement;
use App\Form\EntrainementType;
use App\Repository\EntrainementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/entrainement')]
class EntrainementController extends AbstractController
{
    #[Route('/', name: 'back_entrainement_index', methods: ['GET'])]
    public function index(EntrainementRepository $repository): Response
    {
        return $this->render('back_office/entrainement/index.html.twig', [
            'entrainements' => $repository->findAll(),
        ]);
    }

    #[Route('/new', name: 'back_entrainement_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $entrainement = new Entrainement();
        $form = $this->createForm(EntrainementType::class, $entrainement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($entrainement);
            $em->flush();
            $this->addFlash('success', 'Entrainement cree avec succes.');
            return $this->redirectToRoute('back_entrainement_index');
        }

        return $this->render('back_office/entrainement/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'back_entrainement_show', methods: ['GET'])]
    public function show(Entrainement $entrainement): Response
    {
        return $this->render('back_office/entrainement/show.html.twig', [
            'entrainement' => $entrainement,
        ]);
    }

    #[Route('/{id}/edit', name: 'back_entrainement_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Entrainement $entrainement, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(EntrainementType::class, $entrainement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Entrainement modifie avec succes.');
            return $this->redirectToRoute('back_entrainement_index');
        }

        return $this->render('back_office/entrainement/edit.html.twig', [
            'entrainement' => $entrainement,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/delete', name: 'back_entrainement_delete', methods: ['POST'])]
    public function delete(Request $request, Entrainement $entrainement, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$entrainement->getId(), $request->request->get('_token'))) {
            $em->remove($entrainement);
            $em->flush();
            $this->addFlash('success', 'Entrainement supprime.');
        }
        return $this->redirectToRoute('back_entrainement_index');
    }
}
