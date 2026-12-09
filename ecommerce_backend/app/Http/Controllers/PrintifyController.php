<?php

namespace App\Http\Controllers;
use App\Services\PrintifyService;
use App\Http\Resources\PrintifyProductResource;

class PrintifyController extends Controller
{
    public function getProducts(PrintifyService $printifyService)
    {
        $response = $printifyService->getProducts();
        $products = $response['data'] ?? [];

        return PrintifyProductResource::collection($products);
    }
}
