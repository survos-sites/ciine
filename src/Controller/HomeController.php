<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\CastRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_homepage')]
    public function index(CastRepository $castRepository): Response
    {
        return $this->render('home.html.twig', [
            'casts' => $castRepository->findBy([], ['code' => 'ASC']),
        ]);
    }
}
