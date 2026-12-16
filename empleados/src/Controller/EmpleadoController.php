<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class EmpleadoController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        return new Response ("Bienvenido a la web Empleados");
    }
}
