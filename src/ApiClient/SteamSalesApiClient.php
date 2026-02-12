<?php

namespace App\ApiClient;

use App\DTO\SteamSaleDTO;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class SteamSalesApiClient
{
    public function __construct(private HttpClientInterface $client)
    {
    }

    public function getSale(
        int    $storeID = 1,
        int    $lowerPrice = 5,
        int    $upperPrice = 15,
        int    $pageNumber = 1,
        int    $pageSize = 30,
        string $sort = 'Price'
    )
    {
        $response = $this->client->request(
            'GET',
            'https://www.cheapshark.com/api/1.0/deals',
            [
                'headers' => ['Accept' => 'application/json'],
                'query' => [
                    'storeID' => $storeID,
                    'lowerPrice' => $lowerPrice,
                    'upperPrice' => $upperPrice,
                    'pageNumber' => $pageNumber,
                    'pageSize' => $pageSize,
                    'sort' => $sort,
                ]
            ]
        );

        $data = $response->toArray();
        $deals = [];
        foreach ($data as $deal) {
            $dto = new SteamSaleDTO(
                $deal['title'],
                $deal['salePrice'],
                $deal['normalPrice'],
                $deal['savings'],
                $deal['metacriticScore'],
                $deal['steamRatingText'],
                $deal['steamRatingCount'],
                $deal['steamAppID'],
                $deal['thumb']
            );
            $deals[] = $dto;
        }
        usort($deals, function (SteamSaleDTO $a, SteamSaleDTO $b) {
            return $b->steamRatingCount <=> $a->steamRatingCount;
        });
        return $deals;
    }
}
