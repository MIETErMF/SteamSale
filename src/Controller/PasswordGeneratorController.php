<?php

namespace App\Controller;

use App\Service\PasswordGenerator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PasswordGeneratorController extends AbstractController
{
    #[Route('/generator', name: 'generator')]
    public function passwordGenerator(PasswordGenerator $passwordGenerator): Response
    {

        return new Response($passwordGenerator->repeatPassword(10, true, true));
    }
}
