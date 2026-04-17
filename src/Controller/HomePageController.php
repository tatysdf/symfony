<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomePageController extends AbstractController
{
    #[Route('/home/page', name: 'app_home_page')]
    public function index(): Response
    {
        $table_name = ['Yassine', 'Trésore', 'Randy', 'Lyna'];
        $nom = 'Taty';
        return $this->render('home_page/index.html.twig', [
            'controller_name' => 'HomePageController',
            'nom' => $nom,
            'table_name' => $table_name,

        ]);
    }
}
