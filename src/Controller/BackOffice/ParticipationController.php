<?php

namespace App\Controller\BackOffice;

use App\Entity\Participation;
use App\Form\ParticipationType;
use App\Repository\ParticipationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/participation')]
class ParticipationController extends AbstractController
{
    #[Route('/', name: 'back_participation_index', methods: ['GET'])]
    public function index(ParticipationRepository $repository): Response
    {
        return $this->render('back_office/participation/index.html.twig', [
            'participations' => $repository->findAll(),
        ]);
    }

    #[Route('/new', name: 'back_participation_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $participation = new Participation();
        $form = $this->createForm(ParticipationType::class, $participation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($participation);
            $em->flush();
            $this->addFlash('success', 'Participation creee avec succes.');
            return $this->redirectToRoute('back_participation_index');
        }

        return $this->render('back_office/participation/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'back_participation_show', methods: ['GET'])]
    public function show(Participation $participation): Response
    {
        return $this->render('back_office/participation/show.html.twig', [
            'participation' => $participation,
        ]);
    }

    #[Route('/{id}/edit', name: 'back_participation_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Participation $participation, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(ParticipationType::class, $participation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Participation modifiee avec succes.');
            return $this->redirectToRoute('back_participation_index');
        }

        return $this->render('back_office/participation/edit.html.twig', [
            'participation' => $participation,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/delete', name: 'back_participation_delete', methods: ['POST'])]
    public function delete(Request $request, Participation $participation, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$participation->getId(), $request->request->get('_token'))) {
            $em->remove($participation);
            $em->flush();
            $this->addFlash('success', 'Participation supprimee.');
        }
        return $this->redirectToRoute('back_participation_index');
    }
}
