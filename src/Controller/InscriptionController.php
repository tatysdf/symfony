<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Entity\User;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Form\RegisterUserType;
use Doctrine\ORM\EntityManagerInterface;

final class InscriptionController extends AbstractController
{
    #[Route('/inscription', name: 'app_inscription')]
    public function index(Request $request,EntityManagerInterface $entityManager): Response
    {
       $user= new User(); 
        $form=$this->createForm(RegisterUserType::class,$user);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()){
            $entityManager->persist($user);
            $entityManager->flush();
            
        }
        return $this->render('inscription/index.html.twig', [
            'controller_name' => 'InscriptionController',
            'register' => $form->createView(),
        ]);
    }
}
