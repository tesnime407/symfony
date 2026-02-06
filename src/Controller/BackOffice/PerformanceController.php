<?php

namespace App\Controller\BackOffice;

use App\Entity\Performance;
use App\Form\PerformanceType;
use App\Repository\PerformanceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/performance')]
class PerformanceController extends AbstractController
{
    #[Route('/', name: 'back_performance_index', methods: ['GET'])]
    public function index(PerformanceRepository $repository): Response
    {
        return $this->render('back_office/performance/index.html.twig', [
            'performances' => $repository->findAll(),
        ]);
    }

    #[Route('/new', name: 'back_performance_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $performance = new Performance();
        $form = $this->createForm(PerformanceType::class, $performance);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($performance);
            $em->flush();
            $this->addFlash('success', 'Performance creee avec succes.');
            return $this->redirectToRoute('back_performance_index');
        }

        return $this->render('back_office/performance/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'back_performance_show', methods: ['GET'])]
    public function show(Performance $performance): Response
    {
        return $this->render('back_office/performance/show.html.twig', [
            'performance' => $performance,
        ]);
    }

    #[Route('/{id}/edit', name: 'back_performance_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Performance $performance, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(PerformanceType::class, $performance);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Performance modifiee avec succes.');
            return $this->redirectToRoute('back_performance_index');
        }

        return $this->render('back_office/performance/edit.html.twig', [
            'performance' => $performance,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/delete', name: 'back_performance_delete', methods: ['POST'])]
    public function delete(Request $request, Performance $performance, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$performance->getId(), $request->request->get('_token'))) {
            $em->remove($performance);
            $em->flush();
            $this->addFlash('success', 'Performance supprimee.');
        }
        return $this->redirectToRoute('back_performance_index');
    }
}
