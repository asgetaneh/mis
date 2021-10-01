<?php

namespace App\Controller;

use App\Entity\BuildingRoomPurpose;
use App\Form\BuildingRoomPurposeType;
use App\Repository\BuildingRoomPurposeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Helper\Helper;
use Knp\Component\Pager\PaginatorInterface;


#[Route('/building/room/purpose')]
class BuildingRoomPurposeController extends AbstractController
{
    #[Route('/', name: 'building_room_purpose_index', methods: ['GET', 'POST'])]
    public function index(Request $request, BuildingRoomPurposeRepository $buildingRoomPurposeRepository,PaginatorInterface $paginator): Response
    {
        $buildingRoomPurpose = new BuildingRoomPurpose();
        $form = $this->createForm(BuildingRoomPurposeType::class, $buildingRoomPurpose);
        $form->handleRequest($request);
         $locales = Helper::locales();
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $this->getDoctrine()->getManager();
             $locales = Helper::locales(); 
            // dd($request->request->all());
            foreach ($locales as $key => $value) {
                $buildingRoomPurpose->translate($value)->setName($request->request->get('building_room_purpose')[$value]);
               $buildingRoomPurpose->translate($value)->setDescription($request->request->get('building_room_purpose')[$value.'description']);
            }
            $buildingRoomPurpose->setCreatedAt(new \DateTime());
            $buildingRoomPurpose->setUpdatedAt(new \DateTime());
             $entityManager->persist($buildingRoomPurpose);
             $buildingRoomPurpose->mergeNewTranslations();
            $this->addFlash('success', "new building room purpose is  is added successfuly");
             $entityManager->flush();

            return $this->redirectToRoute('building_room_purpose_index', [], Response::HTTP_SEE_OTHER);
        }
       $building_RoomPurpose = $buildingRoomPurposeRepository->findAll();
         $data = $paginator->paginate(
            $building_RoomPurpose,
            $request->query->getInt('page', 1),
            10
        );
        return $this->render('building_room_purpose/index.html.twig', [
            'building_room_purposes' => $data,
             'form' => $form->createView(),
        ]);
    }

    #[Route('/new', name: 'building_room_purpose_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $buildingRoomPurpose = new BuildingRoomPurpose();
        $form = $this->createForm(BuildingRoomPurposeType::class, $buildingRoomPurpose);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($buildingRoomPurpose);
            $entityManager->flush();

            return $this->redirectToRoute('building_room_purpose_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('building_room_purpose/new.html.twig', [
            'building_room_purpose' => $buildingRoomPurpose,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'building_room_purpose_show', methods: ['GET'])]
    public function show(BuildingRoomPurpose $buildingRoomPurpose): Response
    {
        return $this->render('building_room_purpose/show.html.twig', [
            'building_room_purpose' => $buildingRoomPurpose,
        ]);
    }

    #[Route('/{id}/edit', name: 'building_room_purpose_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, BuildingRoomPurpose $buildingRoomPurpose): Response
    {
        $form = $this->createForm(BuildingRoomPurposeType::class, $buildingRoomPurpose);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            
            $entityManager = $this->getDoctrine()->getManager();
             $locales = Helper::locales(); 
            // dd($request->request->all());
            foreach ($locales as $key => $value) {
                $buildingRoomPurpose->translate($value)->setName($request->request->get('building_room_purpose')[$value]);
               $buildingRoomPurpose->translate($value)->setDescription($request->request->get('building_room_purpose')[$value.'description']);
            }
            $buildingRoomPurpose->setCreatedAt(new \DateTime());
            $buildingRoomPurpose->setUpdatedAt(new \DateTime());
             $entityManager->persist($buildingRoomPurpose);
             $buildingRoomPurpose->mergeNewTranslations();
            $this->addFlash('success', "Building room purpose updated successfuly");
             $entityManager->flush();

            return $this->redirectToRoute('building_room_purpose_index', [], Response::HTTP_SEE_OTHER);
 
         }

        return $this->render('building_room_purpose/edit.html.twig', [
            'building_room_purpose' => $buildingRoomPurpose,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'building_room_purpose_delete', methods: ['POST'])]
    public function delete(Request $request, BuildingRoomPurpose $buildingRoomPurpose): Response
    {
        if ($this->isCsrfTokenValid('delete'.$buildingRoomPurpose->getId(), $request->request->get('_token'))) {
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->remove($buildingRoomPurpose);
            $entityManager->flush();
        }

        return $this->redirectToRoute('building_room_purpose_index', [], Response::HTTP_SEE_OTHER);
    }
}
