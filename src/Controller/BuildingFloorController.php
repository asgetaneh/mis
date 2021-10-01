<?php

namespace App\Controller;

use App\Entity\BuildingFloor;
use App\Form\BuildingFloorType;
use App\Repository\BuildingFloorRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/building-floor')]
class BuildingFloorController extends AbstractController
{
    #[Route('/', name: 'building_floor_index', methods: ['GET','POST'])]
    public function index(Request $request, BuildingFloorRepository $buildingFloorRepository): Response
    {
         $buildingFloor = new BuildingFloor();
        $form = $this->createForm(BuildingFloorType::class, $buildingFloor);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($buildingFloor);
            $entityManager->flush();

            return $this->redirectToRoute('building_floor_index', [], Response::HTTP_SEE_OTHER);
        }
        return $this->render('building_floor/index.html.twig', [
            'building_floors' => $buildingFloorRepository->findAll(),
            'form' => $form->createView(),           
        ]);
    }

    #[Route('/new', name: 'building_floor_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $buildingFloor = new BuildingFloor();
        $form = $this->createForm(BuildingFloorType::class, $buildingFloor);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($buildingFloor);
            $entityManager->flush();

            return $this->redirectToRoute('building_floor_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('building_floor/new.html.twig', [
            'building_floor' => $buildingFloor,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'building_floor_show', methods: ['GET'])]
    public function show(BuildingFloor $buildingFloor): Response
    {
        return $this->render('building_floor/show.html.twig', [
            'building_floor' => $buildingFloor,
        ]);
    }

    #[Route('/{id}/edit', name: 'building_floor_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, BuildingFloor $buildingFloor): Response
    {
        $form = $this->createForm(BuildingFloorType::class, $buildingFloor);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->getDoctrine()->getManager()->flush();

            return $this->redirectToRoute('building_floor_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('building_floor/edit.html.twig', [
            'building_floor' => $buildingFloor,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'building_floor_delete', methods: ['POST'])]
    public function delete(Request $request, BuildingFloor $buildingFloor): Response
    {
        if ($this->isCsrfTokenValid('delete'.$buildingFloor->getId(), $request->request->get('_token'))) {
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->remove($buildingFloor);
            $entityManager->flush();
        }

        return $this->redirectToRoute('building_floor_index', [], Response::HTTP_SEE_OTHER);
    }
}
