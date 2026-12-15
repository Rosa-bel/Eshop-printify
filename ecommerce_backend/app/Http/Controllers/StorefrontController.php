<?php

namespace App\Http\Controllers;

use App\Http\Resources\PrintifyProductDetailsResource;
use App\Services\PrintifyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function show(string $product, PrintifyService $printifyService): View
    {
        $data = $printifyService->getProduct($product);
        abort_unless(! array_key_exists('visible', $data) || $data['visible'] === true, 404);

        $details = (new PrintifyProductDetailsResource($data))->resolve(request());

        return view('products.show', [
            'product' => $details,
            'currency' => config('services.printify.currency', 'USD'),
            'lowestPrice' => collect($details['variants'])->pluck('price')->filter(fn ($price) => $price !== null)->min(),
        ]);
    }

    public function getProductDetails(string $product, PrintifyService $printifyService): JsonResource
    {
        $data = $printifyService->getProduct($product);
        abort_unless(! array_key_exists('visible', $data) || $data['visible'] === true, 404);

        return new PrintifyProductDetailsResource($data);
    }

    public function cart(): View
    {
        $items = collect(session('cart', []));

        return view('cart.index', [
            'items' => $items,
            'total' => $items->sum(fn (array $item) => $item['price'] * $item['quantity']),
            'currency' => config('services.printify.currency', 'USD'),
        ]);
    }

    public function addToCart(Request $request, string $product, PrintifyService $printifyService): RedirectResponse
    {
        $validated = $request->validate([
            'variant_id' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);
        $data = $printifyService->getProduct($product);
        $details = (new PrintifyProductDetailsResource($data))->resolve($request);
        $variant = collect($details['variants'])->firstWhere('id', $validated['variant_id']);

        if (! $variant) {
            return back()->withErrors(['variant_id' => 'That variant is no longer available.']);
        }

        $cart = session('cart', []);
        $key = $product.':'.$variant['id'];
        $cart[$key] = [
            'key' => $key,
            'product_id' => $product,
            'variant_id' => $variant['id'],
            'title' => $details['title'],
            'variant_title' => $variant['title'],
            'image' => $details['images']->first(),
            'price' => $variant['price'],
            'quantity' => min(99, ($cart[$key]['quantity'] ?? 0) + $validated['quantity']),
        ];
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('status', 'Added to your cart.');
    }

    public function updateCart(Request $request, string $key): RedirectResponse
    {
        $validated = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);
        $cart = session('cart', []);
        abort_unless(isset($cart[$key]), 404);
        $cart[$key]['quantity'] = $validated['quantity'];
        session(['cart' => $cart]);

        return back()->with('status', 'Cart updated.');
    }

    public function removeFromCart(string $key): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$key]);
        session(['cart' => $cart]);

        return back()->with('status', 'Item removed from your cart.');
    }
}
