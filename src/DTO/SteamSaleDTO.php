<?php

namespace App\DTO;

class SteamSaleDTO
{
    public function __construct(
        public string $title,
        public float  $salePrice,
        public float  $normalPrice,
        public int    $savings,
        public string $metacriticScore,
        public string $steamRatingText,
        public string $steamRatingCount,
        public string $steamAppID,
        public string $thumb
    )
    {
    }
}