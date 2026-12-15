<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Your cart | {{ config('app.name', 'Shop') }}</title><style>
    *{box-sizing:border-box}body{margin:0;background:#f7f8f5;color:#1c241e;font-family:Inter,ui-sans-serif,system-ui,sans-serif}header{padding:20px max(24px,calc((100% - 900px)/2));background:#fff;border-bottom:1px solid #e4e9e4}main{width:min(900px,calc(100% - 40px));margin:48px auto}h1{letter-spacing:-.05em}.item{display:grid;grid-template-columns:100px 1fr auto;align-items:center;gap:18px;padding:18px 0;border-bottom:1px solid #e4e9e4}.item img{width:100px;height:100px;object-fit:cover;border-radius:10px;background:#edf0ec}.muted{color:#69736b}input{width:76px;padding:9px;border:1px solid #dce3dc;border-radius:7px}button{padding:9px 12px;border:0;border-radius:7px;background:#315b45;color:#fff;font:inherit;cursor:pointer}.remove{background:transparent;color:#8d3333;text-decoration:underline}.sum{text-align:right;font-size:1.2rem;font-weight:700;margin-top:24px}.flash{padding:12px;background:#eef5ef;border-radius:8px}@media(max-width:600px){.item{grid-template-columns:72px 1fr}.item img{width:72px;height:72px}.actions{grid-column:2}.sum{text-align:left}}
</style></head>
<body><header><a href="{{ route('products.index') }}">← Continue shopping</a></header><main>
    <h1>Your cart</h1>
    @if (session('status'))<p class="flash">{{ session('status') }}</p>@endif
    @forelse ($items as $item)
        <article class="item">
            @if ($item['image'])<img src="{{ $item['image'] }}" alt="{{ $item['title'] }}">@else<div></div>@endif
            <div><strong>{{ $item['title'] }}</strong><div class="muted">{{ $item['variant_title'] }}</div><div>{{ $currency }} {{ number_format($item['price'], 2) }}</div></div>
            <div class="actions"><form method="POST" action="{{ route('cart.update', $item['key']) }}" style="display:inline-flex;gap:8px">@csrf @method('PATCH')<input type="number" name="quantity" min="1" max="99" value="{{ $item['quantity'] }}" aria-label="Quantity"><button type="submit">Update</button></form>
                <form method="POST" action="{{ route('cart.remove', $item['key']) }}" style="display:inline">@csrf @method('DELETE')<button class="remove" type="submit">Remove</button></form></div>
        </article>
    @empty
        <p class="muted">Your cart is empty. <a href="{{ route('products.index') }}">Browse the catalogue</a></p>
    @endforelse
    @if ($items->isNotEmpty())<p class="sum">Subtotal: {{ $currency }} {{ number_format($total, 2) }}</p><p class="muted">Final prices will be checked against Printify when you place the order.</p><p style="text-align:right"><a href="{{ route('checkout.create') }}" style="display:inline-block;padding:12px 16px;border-radius:8px;background:#315b45;color:white;text-decoration:none">Continue to shipping details</a></p>@endif
</main></body></html>
