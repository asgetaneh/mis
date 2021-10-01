<?php

namespace App\Controller;

use App\Entity\Building;
use App\Form\BuildingType;
use Knp\Component\Pager\PaginatorInterface;

use App\Repository\BuildingRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Helper\Helper;



#[Route('/building')]
class BuildingController extends AbstractController
{
    #[Route('/', name: 'building_index', methods: ['GET', 'POST'])]
    public function index(Request $request, BuildingRepository $buildingRepository, PaginatorInterface $paginator): Response
    {
         $building = new Building();
        $form = $this->createForm(BuildingType::class, $building);
        $form->handleRequest($request);
         $locales = Helper::locales();
         if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $this->getDoctrine()->getManager();
            foreach ($locales as $key => $value) {
                  $building->translate($value)->setName($request->request->get('building')[$value]);
                $building->translate($value)->setLocation($request->request->get('building')[$value."location"]);
                $building->translate($value)->setCode($request->request->get('building')[$value."code"]);
                $building->translate($value)->setDescription($request->request->get('building')[$value."description"]);
            }//dd();
             $building->setCreatedAt(new \DateTime()); 
             $entityManager->persist($building);
             $building->mergeNewTranslations();
            $entityManager->flush();
            $this->addFlash('success', "new building is added successfuly");
            return $this->redirectToRoute('building_index');

//            return $this->redirectToRoute('building_index', [], Response::HTTP_SEE_OTHER);
        } 
         if ($request->request->get('search')) {
            $buildings = $buildingRepository->search(['name' => $request->request->get('search')]);
         }
        else {$buildings = $buildingRepository->findAlls();}
        
         $data = $paginator->paginate(
            $buildings,
            $request->query->getInt('page', 1),
            10
        );
        //dd($buildings);
        return $this->render('building/index.html.twig', [
            'buildings' => $data,
            'totalbuildings' => $buildingRepository->findAll(),
            'form' => $form->createView(),
        ]);
    }

    #[Route('/new', name: 'building_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $building = new Building();
        $form = $this->createForm(BuildingType::class, $building);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($building);
            $entityManager->flush();

            return $this->redirectToRoute('building_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('building/new.html.twig', [
            'building' => $building,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'building_show', methods: ['GET'])]
    public function show(Building $building): Response
    {
        return $this->render('building/show.html.twig', [
            'building' => $building,
        ]);
    }

    #[Route('/{id}/edit', name: 'building_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Building $building): Response
    {
        $form = $this->createForm(BuildingType::class, $building);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
             $locales = Helper::locales();
            $entityManager = $this->getDoctrine()->getManager();
            foreach ($locales as $key => $value) {
                  $building->translate($value)->setName($request->request->get('building')[$value]);
                $building->translate($value)->setLocation($request->request->get('building')[$value."location"]);
                $building->translate($value)->setCode($request->request->get('building')[$value."code"]);
                $building->translate($value)->setDescription($request->request->get('building')[$value."description"]);
            }//dd();
             $building->setCreatedAt(new \DateTime()); 
             $entityManager->persist($building);
             $building->mergeNewTranslations();
            $entityManager->flush();
            $this->addFlash('success', "building updated successfuly");
//            return $this->redirectToRoute('building_index');
//            
//            $this->getDoctrine()->getManager()->flush();

            return $this->redirectToRoute('building_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('building/edit.html.twig', [
            'building' => $building,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'building_delete', methods: ['POST'])]
    public function delete(Request $request, Building $building): Response
    {
        if ($this->isCsrfTokenValid('delete'.$building->getId(), $request->request->get('_token'))) {
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->remove($building);
            $entityManager->flush();
        }

        return $this->redirectToRoute('building_index', [], Response::HTTP_SEE_OTHER);
    }
//     #[Route('/{id}/{name}/view-location', name: 'building_location', methods: ['GET', 'POST'])]

}
