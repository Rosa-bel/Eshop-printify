<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\CreateOrderService;
use App\Services\OrderPaymentService;
use App\Services\PayPalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request, CreateOrderService $createOrderService): JsonResponse
    {
        $order = $createOrderService->create($request->user(), $request->validated());

        return (new OrderResource($order))->response()->setStatusCode(201);
    }

    public function createPaypalOrder(Request $request, Order $order, PayPalService $paymentService): JsonResponse
    {
        $this->authorizeOrder($request, $order);

        return response()->json($this->startPaypalCheckout($order, $paymentService));
    }

    public function payWithPaypal(Request $request, Order $order, PayPalService $paymentService): RedirectResponse
    {
        $this->authorizeOrder($request, $order);
        $checkout = $this->startPaypalCheckout($order, $paymentService);

        return redirect()->away($checkout['approval_url']);
    }

    public function capturePaypalOrder(Request $request, Order $order, PayPalService $paymentService, OrderPaymentService $orderPaymentService): JsonResponse
    {
        $this->authorizeOrder($request, $order);
        $request->validate(['token' => ['required', 'string', 'max:255']]);
        $response = $this->capturePaypalPayment($order, $request->string('token')->toString(), $paymentService, $orderPaymentService);

        return response()->json($response);
    }

    public function paypalReturn(Request $request, PayPalService $paymentService, OrderPaymentService $orderPaymentService): RedirectResponse
    {
        $request->validate([
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'token' => ['required', 'string', 'max:255'],
        ]);
        $order = Order::findOrFail($request->integer('order_id'));
        $this->authorizeOrder($request, $order);

        try {
            $this->capturePaypalPayment($order, $request->string('token')->toString(), $paymentService, $orderPaymentService);
        } catch (HttpException) {
            return redirect()->route('orders.show', $order)->with('payment_error', 'PayPal did not confirm the payment. Please try again or contact support if you were charged.');
        }

        return redirect()->route('orders.show', $order)->with('status', 'Payment received. Your order is being processed.');
    }

    public function paypalCancel(Request $request): RedirectResponse
    {
        $request->validate(['order_id' => ['required', 'integer', 'exists:orders,id']]);
        $order = Order::findOrFail($request->integer('order_id'));
        $this->authorizeOrder($request, $order);

        return redirect()->route('orders.show', $order)->with('payment_error', 'Payment was cancelled. Your order is still pending.');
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

        return redirect()->route('orders.show', $order)->with('status', 'Your order is ready for payment.');
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($request->user()->id === $order->user_id, 404);

        return view('orders.show', ['order' => $order->load(['items', 'payments'])]);
    }

    /** @return array{paypal_order_id: string, approval_url: string} */
    private function startPaypalCheckout(Order $order, PayPalService $paymentService): array
    {
        abort_unless($order->status?->value === 'pending', 409, 'Only pending orders can be paid.');

        $response = $paymentService->createOrder(
            (string) $order->total,
            route('paypal.return', ['order_id' => $order->id]),
            route('paypal.cancel', ['order_id' => $order->id]),
            $order->currency,
        );
        $paypalOrderId = data_get($response, 'id');
        $approvalUrl = collect(data_get($response, 'links', []))->firstWhere('rel', 'approve')['href'] ?? null;

        abort_unless(is_string($paypalOrderId) && is_string($approvalUrl), 502, 'PayPal did not return an approval link.');

        $payment = $order->payments()->where('status', 'pending')->latest()->firstOrFail();
        $payment->update(['provider' => 'paypal', 'provider_payment_id' => $paypalOrderId]);

        return ['paypal_order_id' => $paypalOrderId, 'approval_url' => $approvalUrl];
    }

    private function capturePaypalPayment(Order $order, string $paypalOrderId, PayPalService $paymentService, OrderPaymentService $orderPaymentService): OrderResource
    {
        if ($order->status?->value === 'paid') {
            return new OrderResource($order->load(['items', 'payments']));
        }

        $payment = $order->payments()->where('provider', 'paypal')->where('provider_payment_id', $paypalOrderId)->latest()->first();
        abort_unless($payment, 422, 'This PayPal order does not belong to the order being paid.');

        $response = $paymentService->captureOrder($paypalOrderId);
        Log::info('PayPal captureOrder response', [
            'order_id' => $order->id,
            'paypal_order_id' => $paypalOrderId,
            'response' => $response,
        ]);
        $capture = data_get($response, 'purchase_units.0.payments.captures.0');

        if (data_get($capture, 'status') !== 'COMPLETED') {
            $orderDetails = $paymentService->getOrder($paypalOrderId);
            $orderCapture = data_get($orderDetails, 'purchase_units.0.payments.captures.0');

            if (data_get($orderCapture, 'status') === 'COMPLETED') {
                $capture = $orderCapture;
            }
        }

        abort_unless(
            data_get($capture, 'status') === 'COMPLETED',
            422,
            'PayPal has not completed this payment.'
        );

        $capturedAmount = data_get($capture, 'amount.value');
        $capturedCurrency = data_get($capture, 'amount.currency_code');
        abort_unless(
            is_numeric($capturedAmount)
                && (int) round((float) $capturedAmount * 100) === (int) round((float) $order->total * 100)
                && $capturedCurrency === $order->currency,
            422,
            'The captured PayPal amount does not match this order.'
        );

        $captureId = data_get($capture, 'id');
        abort_unless(is_string($captureId) && $captureId !== '', 422, 'PayPal did not return a capture reference.');

        $paidOrder = $orderPaymentService->markPaymentValidated($order, 'paypal', $captureId);

        return new OrderResource($paidOrder);
    }

    private function authorizeOrder(Request $request, Order $order): void
    {
        abort_unless($request->user()?->id === $order->user_id, 404);
    }
}
