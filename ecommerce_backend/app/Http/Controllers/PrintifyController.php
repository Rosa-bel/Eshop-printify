<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetProductsRequest;
use App\Http\Resources\PrintifyProductResource;
use App\Services\PrintifyService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use RuntimeException;

class PrintifyController extends Controller
{
    /** Public JSON catalogue for product cards and checkout clients. */
    public function getProducts(GetProductsRequest $request, PrintifyService $printifyService): AnonymousResourceCollection|JsonResponse
    {
        $page = $request->page();
        $limit = $request->limit();

        try {
            return PrintifyProductResource::collection(
                $this->productPage($request, $printifyService, $page, $limit)
            );
        } catch (RuntimeException $exception) {
            return response()->json(['message' => $exception->getMessage()], 503);
        } catch (ConnectionException|RequestException $exception) {
            report($exception);

            return response()->json(['message' => 'The product catalogue is temporarily unavailable.'], 502);
        }
    }

    /** Server-rendered public storefront using the same API resource shape. */
    public function catalog(GetProductsRequest $request, PrintifyService $printifyService): Response|View
    {
        $page = $request->page();
        $limit = $request->limit();

        try {
            $products = $this->productPage($request, $printifyService, $page, $limit)
                ->through(fn (array $product) => (new PrintifyProductResource($product))->resolve($request));

            return view('products.index', [
                'products' => $products,
                'catalogError' => null,
            ]);
        } catch (RuntimeException $exception) {
            return response()->view('products.index', [
                'products' => new LengthAwarePaginator([], 0, $limit, $page),
                'catalogError' => $exception->getMessage(),
            ], 503);
        } catch (ConnectionException|RequestException $exception) {
            report($exception);

            return response()->view('products.index', [
                'products' => new LengthAwarePaginator([], 0, $limit, $page),
                'catalogError' => 'The product catalogue is temporarily unavailable. Please try again shortly.',
            ], 502);
        }
    }

    private function productPage(
        GetProductsRequest $request,
        PrintifyService $printifyService,
        int $page,
        int $limit
    ): LengthAwarePaginator {
        $response = $printifyService->getProducts($page, $limit);
        $products = collect($response['data'] ?? [])
            ->filter(fn (array $product) => ! array_key_exists('visible', $product) || $product['visible'] === true)
            ->values();

        return new LengthAwarePaginator(
            $products,
            (int) ($response['total'] ?? $products->count()),
            $limit,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->except('page'),
            ],
        );
    }
}
