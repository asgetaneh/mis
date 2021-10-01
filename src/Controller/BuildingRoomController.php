<?php

namespace App\Controller;

use App\Entity\BuildingRoom;
use App\Form\BuildingRoomType;
use App\Repository\BuildingRoomRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Building;
use App\Helper\Helper;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use App\Entity\BuildingRoomPurpose;
use App\Repository\BuildingRoomPurposeRepository;
use App\Repository\BuildingFloorRepository;
use App\Repository\BuildingRepository;



#[Route('/building-room')]
class BuildingRoomController extends AbstractController
{
    #[Route('/', name: 'building_room_index', methods: ['GET','POST'])]
    public function index(Request $request, BuildingRoomRepository $buildingRoomRepository): Response
    {
        $buildingRoom = new BuildingRoom();
        $form = $this->createForm(BuildingRoomType::class, $buildingRoom);
         $filterform = $this->createFormBuilder()
        ->setAction($this->generateUrl('building_room_index'))
        ->setMethod('POST')
            ->add('building', EntityType::class, [  'class' => Building::class,  'multiple' => true,   'required' => false,])
            ->add('building_room_purpose', EntityType::class, ['class' => BuildingRoomPurpose::class,'multiple' => true,'required' => false, ])
            ->getForm();
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $this->getDoctrine()->getManager();
            $locales = Helper::locales(); 
            foreach ($locales as $key => $value) {
                  $buildingRoom->translate($value)->setName($request->request->get('building_room')[$value]);
                  $buildingRoom->translate($value)->setCode($request->request->get('building_room')[$value.'code']);
              }
              $entityManager->persist($buildingRoom);
             $buildingRoom->mergeNewTranslations();
            $this->addFlash('success', "new building is added successfuly");
            $entityManager->flush();
            
              return $this->redirectToRoute('building_room_index', [], Response::HTTP_SEE_OTHER);
        }//dd($filterform->isSubmitted());
        if ($filterform->isSubmitted() && $filterform->isValid()) {
            $building_rooms = $buildingRoomRepository->search($filterform->getData());
        } elseif ($request->query->get('search')) {
            $building_rooms = $buildingRoomRepository->search(['name' => $request->query->get('search')]);
        } else       
            $building_rooms = $buildingRoomRepository->findAll();
        
        return $this->render('building_room/index.html.twig', [
            'building_rooms' => $building_rooms,
             'form' => $form->createView(),
             'filterform' => $filterform->createView()
        ]);
    }

    #[Route('/new', name: 'building_room_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $buildingRoom = new BuildingRoom();
        $form = $this->createForm(BuildingRoomType::class, $buildingRoom);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($buildingRoom);
            $entityManager->flush();

            return $this->redirectToRoute('building_room_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('building_room/new.html.twig', [
            'building_room' => $buildingRoom,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'building_room_show', methods: ['GET'])]
    public function show(BuildingRoom $buildingRoom): Response
    {
        return $this->render('building_room/show.html.twig', [
            'building_room' => $buildingRoom,
        ]);
    }
   

    #[Route('/{id}/edit', name: 'building_room_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, BuildingRoom $buildingRoom): Response
    {
        $form = $this->createForm(BuildingRoomType::class, $buildingRoom);
        $form->handleRequest($request);
         $entityManager = $this->getDoctrine()->getManager();
        if ($form->isSubmitted() && $form->isValid()) {
            $locales = Helper::locales();
            foreach ($locales as $key => $value) {
                 $buildingRoom->translate($value)->setName($request->request->get('building_room')[$value]);
             // $buildingRoom->translate($value)->setCode($request->request->get('building_room')[$value.'code']);
            }
              $entityManager->persist($buildingRoom);
             $buildingRoom->mergeNewTranslations();
            $this->addFlash('success', "Building Room updated successfuly");
            $entityManager->flush();
            
              return $this->redirectToRoute('building_room_in_building' , array('building' => $buildingRoom->getBuilding()->getId()), Response::HTTP_SEE_OTHER);
        }            
//            return $this->redirectToRoute(
//                'building_room_in_building',
//                array('building' => $buildingRoom->getBuilding()->getId()),
//                Response::HTTP_MOVED_PERMANENTLY // = 301
//            );
////            return $this->redirectToRoute('building_room_in_building', array('building' => $buildingRoom->getBuilding()), [], Response::HTTP_MOVED_PERMANENTLY);
//        }

        return $this->render('building_room/edit.html.twig', [
            'building_room' => $buildingRoom,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'building_room_delete', methods: ['POST'])]
    public function delete(Request $request, BuildingRoom $buildingRoom): Response
    {
        if ($this->isCsrfTokenValid('delete'.$buildingRoom->getId(), $request->request->get('_token'))) {
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->remove($buildingRoom);
            $entityManager->flush();
        }

        return $this->redirectToRoute('building_room_index', [], Response::HTTP_SEE_OTHER);
    }
    
     #[Route('/{building}/room-by-building', name: 'building_room_in_building', methods: ['GET', 'POST'])]
    public function byBuilding(Request $request, Building $building, BuildingRepository $buildingRepository, BuildingRoomRepository $buildingRoomRepository,PaginatorInterface $paginator, BuildingFloorRepository $buildingFloorRepository, BuildingRoomPurposeRepository $buildingRoomPurposeRepository): Response
    {  
         $buildingRoom = new BuildingRoom();
        $form = $this->createForm(BuildingRoomType::class, $buildingRoom);
        
        // to filter form
        $filterform = $this->createFormBuilder()
        ->setAction($this->generateUrl('building_room_in_building' , array('building' => $building->getId())))
        ->setMethod('GET')
            ->add('building', EntityType::class, [  'class' => Building::class,  'multiple' => true,   'required' => false, ])
            ->add('building_room_purpose', EntityType::class, [  'class' => BuildingRoomPurpose::class, 'multiple' => true, 'required' => false,])
            ->getForm();
        $form->handleRequest($request);
         $filterform->handleRequest($request);
        // dd($filterform);
         
         if ($filterform->isSubmitted() && $filterform->isValid()) {
            $building_rooms = $buildingRoomRepository->search($filterform->getData());
            //dd($building_rooms);
         } else if ($request->request->get('search')) {
            $building_rooms = $buildingRoomRepository->search(['name' => $request->query->get('search')]);
         } else  {     
            $building_rooms = $buildingRoomRepository->findByBuilding($building);
         }

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $this->getDoctrine()->getManager();
            $dubuilding = $buildingRepository->findOneBySomeField($building);
              $locales = Helper::locales(); 
              $duplicate = $request->request->get('building_room')['duplicate_same_room']; 
              if($duplicate < 2){
                 //dd($request->request->all());
               foreach ($locales as $key => $value) {
                    $buildingRoom->translate($value)->setName($request->request->get('building_room')[$value]);
                   } 
                $buildingRoom->setBuilding($dubuilding);               
                $entityManager->persist($buildingRoom);
                $buildingRoom->mergeNewTranslations();
                $this->addFlash('success', "new building is added successfuly");
                $entityManager->flush();
              }
            else {
               for($index=1;$index <= $duplicate; $index++) {
                 $buildingRoom = new BuildingRoom();
                 $br = $buildingRoomRepository->findNextcodeOfBuilding($building); 
                 if($br) $next_code = $br->getCode()+1;
                 else {$next_code = 1;}
                    
                     $numlength = strlen((string)$next_code);
                    if($numlength == 1) $code = '00'.$next_code;
                    elseif($numlength == 2) $code = '0'.$next_code;
                    else $code = $next_code; //echo 'code='.$code."<br/>";
                 foreach ($locales as $key => $value) {
                    $buildingRoom->translate($value)->setName($request->request->get('building_room')[$value]);
                   }
                 $buildingRoom->setCode($code);
                 $buildingRoom->setArea($request->request->get('building_room')['area']);
                 $buildingRoom->setNumberOfSit($request->request->get('building_room')['number_of_sit']);               
                 $buildingRoom->setIsUsable($request->request->get('building_room')['is_usable']);  
                $floor = $buildingFloorRepository->findOneBySomeField($request->request->get('building_room')['buildingFloor']);
                $buildingRoom->setBuildingFloor($floor);      
                $brpurpose = $buildingRoomPurposeRepository->findOneBySomeField($request->request->get('building_room')['BuildingRoomPurpose']);
                $buildingRoom->setBuildingRoomPurpose($brpurpose); 
                //$dubuilding = $buildingRepository->findOneBySomeField($request->request->get('building_room')['Building']);
                $buildingRoom->setBuilding($dubuilding);               
                $entityManager->persist($buildingRoom);
                $buildingRoom->mergeNewTranslations();
                 $entityManager->flush();
                 // dump($buildingRoom);
               } 
               $this->addFlash('success', "new building is added successfuly");
               // dd($request->request->get('building_room'));
            }
            
              return $this->redirectToRoute('building_room_in_building' , array('building' => $buildingRoom->getBuilding()->getId()), Response::HTTP_SEE_OTHER);
        }
       if (!$filterform->isSubmitted()) {
          $data = $paginator->paginate(
            $building_rooms,
            $request->query->getInt('page', 1),
            5
       );}
        else {
           $data = $paginator->paginate(
            $building_rooms,
            $request->query->getInt('page', 1),
            5000
       );
       }
         return $this->render('building_room/index.html.twig', [
            'building_rooms' => $data,
            'form' => $form->createView(),
            'filterform' => $filterform->createView()
         ]);
    }
     
}
