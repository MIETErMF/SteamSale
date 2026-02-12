<?php

namespace App\Controller;

use App\ApiClient\SteamSalesApiClient;
use App\Service\PasswordGenerator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SteamSalesController extends AbstractController
{
    #[Route('/sales', name: 'sales')]
    public function sales(SteamSalesApiClient $client): Response
    {
        return $this->render('sales/index.html.twig', ['deals'=>$client->getSale()]);
    }
}
