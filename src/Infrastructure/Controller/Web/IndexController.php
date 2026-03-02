<?php

declare(strict_types=1);

namespace App\Infrastructure\Controller\Web;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class IndexController extends AbstractController
{
    #[Route('/', name: 'index', methods: ['GET'])]
    public function __invoke(): Response
    {
        return $this->render('index.html.twig', [
            'app_name' => $this->getParameter('app.name'),
        ]);
    }
}
