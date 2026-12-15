<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Browse the products available in our shop.">
    <title>Shop | {{ config('app.name', 'Laravel') }}</title>
    <style>
        :root { color-scheme: light; --ink: #1c241e; --muted: #69736b; --line: #e4e9e4; --accent: #315b45; --paper: #f7f8f5; }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--paper); color: var(--ink); font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        .shell { width: min(1200px, calc(100% - 40px)); margin: 0 auto; }
        header { border-bottom: 1px solid var(--line); background: #fff; }
        .topbar { min-height: 72px; display: flex; align-items: center; justify-content: space-between; gap: 24px; }
        .brand { color: var(--ink); font-size: 1.05rem; font-weight: 750; letter-spacing: -.04em; text-decoration: none; }
        .top-link { color: var(--muted); font-size: .9rem; text-decoration: none; }
        main { padding: 68px 0 88px; }
        .intro { max-width: 640px; margin-bottom: 34px; }
        .eyebrow { margin: 0 0 12px; color: var(--accent); font-size: .75rem; font-weight: 750; letter-spacing: .14em; text-transform: uppercase; }
        h1 { margin: 0; font-size: clamp(2.2rem, 5vw, 3.6rem); letter-spacing: -.065em; line-height: 1; }
        .intro-copy { margin: 16px 0 0; color: var(--muted); font-size: 1rem; line-height: 1.6; }
        .grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 24px 18px; }
        .card { min-width: 0; overflow: hidden; border: 1px solid var(--line); border-radius: 14px; background: #fff; }
        .image-wrap { position: relative; aspect-ratio: 4 / 4.6; overflow: hidden; background: #edf0ec; }
        .image-wrap img { width: 100%; height: 100%; display: block; object-fit: cover; transition: transform .35s ease; }
        .card:hover .image-wrap img { transform: scale(1.035); }
        .placeholder { height: 100%; display: grid; place-items: center; color: #8b958d; font-size: .9rem; }
        .badge { position: absolute; top: 12px; left: 12px; padding: 7px 10px; border-radius: 999px; background: #fff; color: var(--ink); font-size: .72rem; font-weight: 700; }
        .badge.sold-out { background: #252d27; color: #fff; }
        .details { padding: 16px; }
        .title { margin: 0; font-size: .98rem; font-weight: 650; line-height: 1.4; }
        .price { margin: 8px 0 0; color: var(--accent); font-size: .92rem; font-weight: 700; }
        .price-note { color: var(--muted); font-weight: 450; }
        .pagination { display: flex; align-items: center; justify-content: center; gap: 18px; margin-top: 36px; }
        .pagination a, .pagination span { min-width: 92px; padding: 10px 14px; border: 1px solid var(--line); border-radius: 9px; background: #fff; color: var(--ink); font-size: .88rem; text-align: center; text-decoration: none; }
        .pagination span { min-width: 120px; border-color: transparent; background: transparent; color: var(--muted); }
        .pagination .disabled { color: #a2aaa4; background: #f2f4f1; }
        .empty { padding: 52px 24px; border: 1px dashed #cbd4cc; border-radius: 14px; background: #fff; text-align: center; color: var(--muted); }
        .empty h2 { margin: 0 0 8px; color: var(--ink); font-size: 1.2rem; }
        footer { padding: 24px 0; border-top: 1px solid var(--line); color: var(--muted); font-size: .85rem; }
        @media (max-width: 960px) { .grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 680px) { .shell { width: min(100% - 28px, 520px); } main { padding: 48px 0 64px; } .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px 10px; } .details { padding: 12px; } .title { font-size: .9rem; } .image-wrap { aspect-ratio: 4 / 4.8; } }
        @media (max-width: 360px) { .grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<header>
    <div class="shell topbar">
        <a class="brand" href="{{ route('home') }}">{{ config('app.name', 'Shop') }}</a>
        <nav style="display:flex;align-items:center;gap:18px">
            @auth
                <a class="top-link" href="{{ route('cart.index') }}">Cart ({{ count(session('cart', [])) }})</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="top-link" style="border:0;background:none;cursor:pointer">Log out</button></form>
            @else
                <a class="top-link" href="{{ route('login') }}">Log in</a>
                <a class="top-link" href="{{ route('register') }}">Create account</a>
            @endauth
        </nav>
    </div>
</header>

<main class="shell">
    <section class="intro" aria-labelledby="catalog-title">
        <p class="eyebrow">The collection</p>
        <h1 id="catalog-title">Shop products</h1>
        <p class="intro-copy">Explore the products currently available from our catalogue.</p>
    </section>

    @if ($catalogError)
        <section class="empty" role="status">
            <h2>Catalogue unavailable</h2>
            <p>{{ $catalogError }}</p>
        </section>
    @elseif ($products->isEmpty())
        <section class="empty">
            <h2>No products to show yet</h2>
            <p>Please check back soon.</p>
        </section>
    @else
        <section class="grid" aria-label="Available products">
            @foreach ($products as $product)
                <article class="card">
                    <div class="image-wrap">
                        @if ($product['main_image'])
                            <img src="{{ $product['main_image'] }}" alt="{{ $product['title'] }}" loading="lazy">
                        @else
                            <div class="placeholder" aria-label="No product image">Image coming soon</div>
                        @endif
                        @unless ($product['available'])
                            <span class="badge sold-out">Sold out</span>
                        @endunless
                    </div>
                    <div class="details">
                        <h2 class="title"><a href="{{ route('products.show', $product['id']) }}" style="color:inherit;text-decoration:none">{{ $product['title'] }}</a></h2>
                        @if ($product['price']['lowest'] !== null)
                            @php
                                $currency = $product['price']['currency'];
                                $symbol = ['USD' => '$', 'CAD' => 'CA$', 'AUD' => 'A$', 'EUR' => '€', 'GBP' => '£'][strtoupper($currency)] ?? strtoupper($currency).' ';
                                $differentPrices = $product['price']['lowest'] !== $product['price']['highest'];
                            @endphp
                            <p class="price">
                                @if ($differentPrices)<span class="price-note">From </span>@endif{{ $symbol }}{{ number_format($product['price']['lowest'], 2) }}
                            </p>
                        @else
                            <p class="price">Price unavailable</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </section>
        @if ($products->lastPage() > 1)
            <nav class="pagination" aria-label="Product pages">
                @if ($products->previousPageUrl())
                    <a href="{{ $products->previousPageUrl() }}" rel="prev">Previous</a>
                @else
                    <span class="disabled" aria-disabled="true">Previous</span>
                @endif

                <span>Page {{ $products->currentPage() }} of {{ $products->lastPage() }}</span>

                @if ($products->nextPageUrl())
                    <a href="{{ $products->nextPageUrl() }}" rel="next">Next</a>
                @else
                    <span class="disabled" aria-disabled="true">Next</span>
                @endif
            </nav>
        @endif
    @endif
</main>

<footer><div class="shell">{{ config('app.name', 'Shop') }} · Product availability and pricing may change.</div></footer>
</body>
</html>
