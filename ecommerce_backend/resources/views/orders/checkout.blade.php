<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Shipping details | {{ config('app.name', 'Shop') }}</title><style>
*{box-sizing:border-box}body{margin:0;background:#f7f8f5;color:#1c241e;font-family:Inter,ui-sans-serif,system-ui,sans-serif}header{padding:20px max(24px,calc((100% - 900px)/2));background:#fff;border-bottom:1px solid #e4e9e4}main{width:min(900px,calc(100% - 32px));margin:40px auto;display:grid;grid-template-columns:1.2fr .8fr;gap:36px}.panel{background:#fff;border:1px solid #e4e9e4;border-radius:12px;padding:24px}h1,h2{margin-top:0;letter-spacing:-.04em}.grid{display:grid;grid-template-columns:1fr 1fr;gap:0 14px}label{display:block;margin:12px 0 6px;font-size:.9rem;font-weight:650}input{width:100%;padding:11px;border:1px solid #dce3dc;border-radius:7px;font:inherit}button{width:100%;margin-top:20px;padding:13px;border:0;border-radius:8px;background:#315b45;color:#fff;font:inherit;font-weight:700;cursor:pointer}.error{color:#a22525;font-size:.85rem}.muted{color:#69736b;font-size:.9rem}.item{padding:12px 0;border-bottom:1px solid #e4e9e4}.total{font-weight:700;text-align:right}.flash{padding:10px;background:#eef5ef;border-radius:8px}@media(max-width:700px){main{grid-template-columns:1fr;margin-top:24px}.grid{grid-template-columns:1fr}}
</style></head>
<body><header><a href="{{ route('cart.index') }}">← Back to cart</a></header><main>
<section class="panel"><h1>Shipping details</h1><p class="muted">Your order will be saved as pending payment. Payment processing is not enabled yet.</p>
<form method="POST" action="{{ route('checkout.store') }}">@csrf
<div class="grid">
<div><label for="first_name">First name</label><input id="first_name" name="address_to[first_name]" value="{{ old('address_to.first_name', explode(' ', auth()->user()->name)[0] ?? '') }}" required>@error('address_to.first_name')<div class="error">{{ $message }}</div>@enderror</div>
<div><label for="last_name">Last name</label><input id="last_name" name="address_to[last_name]" value="{{ old('address_to.last_name') }}" required>@error('address_to.last_name')<div class="error">{{ $message }}</div>@enderror</div>
<div><label for="email">Email</label><input id="email" name="address_to[email]" type="email" value="{{ old('address_to.email', auth()->user()->email) }}" required>@error('address_to.email')<div class="error">{{ $message }}</div>@enderror</div>
<div><label for="phone">Phone</label><input id="phone" name="address_to[phone]" value="{{ old('address_to.phone') }}" required>@error('address_to.phone')<div class="error">{{ $message }}</div>@enderror</div>
<div><label for="country">Country code (2 letters)</label><input id="country" name="address_to[country]" value="{{ old('address_to.country') }}" maxlength="2" placeholder="FR" required>@error('address_to.country')<div class="error">{{ $message }}</div>@enderror</div>
<div><label for="region">Region / state</label><input id="region" name="address_to[region]" value="{{ old('address_to.region') }}"></div>
<div style="grid-column:1/-1"><label for="address1">Address</label><input id="address1" name="address_to[address1]" value="{{ old('address_to.address1') }}" required>@error('address_to.address1')<div class="error">{{ $message }}</div>@enderror</div>
<div style="grid-column:1/-1"><label for="address2">Apartment, suite, etc. (optional)</label><input id="address2" name="address_to[address2]" value="{{ old('address_to.address2') }}"></div>
<div><label for="city">City</label><input id="city" name="address_to[city]" value="{{ old('address_to.city') }}" required>@error('address_to.city')<div class="error">{{ $message }}</div>@enderror</div>
<div><label for="zip">Postal code</label><input id="zip" name="address_to[zip]" value="{{ old('address_to.zip') }}" required>@error('address_to.zip')<div class="error">{{ $message }}</div>@enderror</div>
</div>
<input type="hidden" name="shipping_method" value="1">
<button type="submit">Save order</button>
</form></section>
<aside class="panel"><h2>Order summary</h2>@foreach ($items as $item)<div class="item"><strong>{{ $item['title'] }}</strong><div class="muted">{{ $item['variant_title'] }} · Qty {{ $item['quantity'] }}</div></div>@endforeach<p class="muted">Current cart estimates only. Prices are refreshed from Printify when saved.</p></aside>
</main></body></html>
