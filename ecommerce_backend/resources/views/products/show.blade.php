<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product['title'] }} | {{ config('app.name', 'Shop') }}</title>
    <style>
        :root{--ink:#1c241e;--muted:#69736b;--line:#e4e9e4;--accent:#315b45;--paper:#f7f8f5}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font-family:Inter,ui-sans-serif,system-ui,sans-serif}a{color:var(--accent)}header{padding:20px max(24px,calc((100% - 1100px)/2));background:#fff;border-bottom:1px solid var(--line);display:flex;justify-content:space-between}main{width:min(1100px,calc(100% - 40px));margin:48px auto}.layout{display:grid;grid-template-columns:minmax(0,420px) minmax(0,1fr);align-items:start;gap:56px}.hero{display:block;width:100%;max-height:420px;aspect-ratio:1/1;object-fit:contain;border-radius:16px;background:#edf0ec}.gallery{display:flex;gap:10px;overflow:auto;margin-top:12px}.gallery img{width:76px;height:76px;object-fit:cover;border-radius:8px}.muted{color:var(--muted)}h1{font-size:clamp(2rem,5vw,3rem);letter-spacing:-.05em;margin:0}.price{color:var(--accent);font-size:1.25rem;font-weight:700}label{display:block;font-weight:650;margin:22px 0 8px}select,input{padding:12px;border:1px solid var(--line);border-radius:8px;background:#fff;font:inherit;width:100%}button{width:100%;margin-top:18px;padding:14px;border:0;border-radius:9px;background:var(--accent);color:#fff;font-weight:700;font:inherit;cursor:pointer}.errors{color:#a22525}.flash{padding:12px;background:#eef5ef;border-radius:8px}@media(max-width:720px){.layout{grid-template-columns:1fr;gap:28px}.hero{max-width:100%;max-height:360px}main{margin-top:28px}}
    </style>
</head>
<body>
<header><a href="{{ route('products.index') }}">Back to shop</a><a href="{{ route('cart.index') }}">Cart ({{ count(session('cart', [])) }})</a></header>
<main>
    @if (session('status'))<p class="flash">{{ session('status') }}</p>@endif
    <div class="layout">
        <section>
            @if ($product['images']->isNotEmpty())<img class="hero" src="{{ $product['images']->first() }}" alt="{{ $product['title'] }}">@else<div class="hero"></div>@endif
            @if ($product['images']->count() > 1)<div class="gallery">@foreach ($product['images']->skip(1) as $image)<img src="{{ $image }}" alt="{{ $product['title'] }}">@endforeach</div>@endif
        </section>
        <section>
            <p class="muted">Product details</p><h1>{{ $product['title'] }}</h1>
            <p class="price">@if ($lowestPrice !== null)From {{ $currency }} {{ number_format($lowestPrice, 2) }}@else Price unavailable @endif</p>
            @if ($product['description'])<div class="description">{!! nl2br(e($product['description'])) !!}</div>@endif
            @if ($product['variants']->isNotEmpty())
                <form method="POST" action="{{ route('cart.add', $product['id']) }}">@csrf
                    <label for="variant_id">Variant (size, colour and other options)</label>
                    <select id="variant_id" name="variant_id" required>
                        @foreach ($product['variants'] as $variant)<option value="{{ $variant['id'] }}">{{ $variant['title'] ?: 'Standard' }}@if ($variant['price'] !== null) — {{ $currency }} {{ number_format($variant['price'], 2) }}@endif</option>@endforeach
                    </select>
                    @error('variant_id')<p class="errors">{{ $message }}</p>@enderror
                    <label for="quantity">Quantity</label><input id="quantity" name="quantity" type="number" min="1" max="99" value="1" required>
                    @error('quantity')<p class="errors">{{ $message }}</p>@enderror
                    <button type="submit">Add to cart</button>
                </form>
            @else
                <p class="muted">This product is currently unavailable.</p>
            @endif
        </section>
    </div>
</main>
</body>
</html>
