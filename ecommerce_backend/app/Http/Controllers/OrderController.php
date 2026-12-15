<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\CreateOrderService;
use App\Services\OrderPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request, CreateOrderService $createOrderService): JsonResponse
    {
        $order = $createOrderService->create($request->user(), $request->validated());

        return (new OrderResource($order))->response()->setStatusCode(201);
    }

    public function simulatePayment(Request $request, Order $order, OrderPaymentService $paymentService): OrderResource
    {
        abort_unless(app()->environment(['local', 'testing']), 404);
        abort_unless($request->user()->id === $order->user_id, 404);

        return new OrderResource($paymentService->markPaymentValidated(
            $order,
            'development',
            'dev-'.$order->external_id,
        )->load('items'));
    }

    public function checkoutForm(): View|RedirectResponse
    {
        if (empty(session('cart', []))) {
            return redirect()->route('cart.index')->with('status', 'Your cart is empty.');
        }

        return view('orders.checkout', [
            'items' => collect(session('cart', [])),
            'currency' => config('services.printify.currency', 'USD'),
        ]);
    }

    public function checkout(Request $request, CreateOrderService $createOrderService): RedirectResponse
    {
        $cart = session('cart', []);
        abort_if(empty($cart), 422, 'Your cart is empty.');

        $validated = $request->validate([
            'address_to.first_name' => ['required', 'string', 'max:255'],
            'address_to.last_name' => ['required', 'string', 'max:255'],
            'address_to.email' => ['required', 'email', 'max:255'],
            'address_to.phone' => ['required', 'string', 'max:50'],
            'address_to.country' => ['required', 'string', 'size:2'],
            'address_to.region' => ['nullable', 'string', 'max:255'],
            'address_to.address1' => ['required', 'string', 'max:255'],
            'address_to.address2' => ['nullable', 'string', 'max:255'],
            'address_to.city' => ['required', 'string', 'max:255'],
            'address_to.zip' => ['required', 'string', 'max:30'],
            'shipping_method' => ['sometimes', 'integer', 'min:1'],
        ]);
        $validated['line_items'] = collect($cart)->map(fn (array $item): array => [
            'product_id' => $item['product_id'],
            'variant_id' => (string) $item['variant_id'],
            'quantity' => $item['quantity'],
        ])->values()->all();

        $order = $createOrderService->create($request->user(), $validated, 'web_cart');
        session()->forget('cart');

        return redirect()->route('orders.show', $order)->with('status', 'Order saved. Payment is not configured yet.');
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($request->user()->id === $order->user_id, 404);

        return view('orders.show', ['order' => $order->load(['items', 'payments'])]);
    }
}
