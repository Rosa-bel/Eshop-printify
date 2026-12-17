<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Order {{ $order->label }} | {{ config('app.name', 'Shop') }}</title><style>
*{box-sizing:border-box}body{margin:0;background:#f7f8f5;color:#1c241e;font-family:Inter,ui-sans-serif,system-ui,sans-serif}header{padding:20px max(24px,calc((100% - 850px)/2));background:#fff;border-bottom:1px solid #e4e9e4}main{width:min(850px,calc(100% - 32px));margin:48px auto}.panel{padding:26px;background:#fff;border:1px solid #e4e9e4;border-radius:12px}h1{margin:0 0 10px;letter-spacing:-.04em}.muted{color:#69736b}.item{padding:14px 0;border-bottom:1px solid #e4e9e4;display:flex;justify-content:space-between;gap:16px}.total{text-align:right;font-weight:750;font-size:1.15rem}.notice{padding:14px;border-radius:8px;background:#fff7e8;color:#684c17}
</style></head><body><header><a href="{{ route('products.index') }}">Continue shopping</a></header><main><section class="panel">
<h1>Order {{ $order->label }}</h1><p class="muted">Reference {{ $order->external_id }}</p>
@if (session('status'))<p class="notice">{{ session('status') }}</p>@endif
@if (session('payment_error'))<p class="notice">{{ session('payment_error') }}</p>@endif
<p>Status: <strong>{{ strtoupper($order->status->value) }}</strong></p>
@if ($order->status->value === 'pending')
<form method="POST" action="{{ route('orders.paypal.create', $order) }}">@csrf<button type="submit" style="padding:13px 18px;border:0;border-radius:8px;background:#315b45;color:white;font:inherit;font-weight:700;cursor:pointer">Pay with PayPal</button></form>
@elseif ($order->status->value === 'paid')
<p class="notice">Payment confirmed. Your order is being processed.</p>
@endif
@foreach ($order->items as $item)<div class="item"><div><strong>{{ $item->product_title }}</strong><div class="muted">{{ $item->variant_title }} · Quantity {{ $item->quantity }}</div></div><div>{{ $order->currency }} {{ number_format((float) $item->unit_price * $item->quantity, 2) }}</div></div>@endforeach
<p class="muted">Shipping and tax are currently recorded as zero.</p><p class="total">Total: {{ $order->currency }} {{ number_format((float) $order->total, 2) }}</p>
</section></main></body></html>
