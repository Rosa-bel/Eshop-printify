<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('title') | {{ config('app.name', 'Shop') }}</title><style>
    *{box-sizing:border-box}body{margin:0;background:#f7f8f5;color:#1c241e;font-family:Inter,ui-sans-serif,system-ui,sans-serif}header{padding:20px max(24px,calc((100% - 960px)/2));background:#fff;border-bottom:1px solid #e4e9e4}header a{color:#315b45;text-decoration:none;font-weight:700}.panel{width:min(440px,calc(100% - 32px));margin:64px auto;padding:32px;border:1px solid #e4e9e4;border-radius:14px;background:white}h1{margin:0 0 8px;letter-spacing:-.05em}p{color:#69736b;line-height:1.5}label{display:block;margin:17px 0 7px;font-size:.92rem;font-weight:650}input{width:100%;padding:12px;border:1px solid #dce3dc;border-radius:8px;font:inherit}button{width:100%;margin-top:20px;padding:13px;border:0;border-radius:8px;background:#315b45;color:white;font:inherit;font-weight:700;cursor:pointer}.links{display:flex;justify-content:space-between;gap:12px;margin-top:18px;font-size:.9rem}.links a{color:#315b45}.error{color:#a22525;font-size:.88rem}.flash{padding:12px;background:#eef5ef;border-radius:8px;color:#315b45}
</style></head><body><header><a href="{{ route('products.index') }}">{{ config('app.name', 'Shop') }}</a></header><main class="panel">
    @if (session('status'))<p class="flash">{{ session('status') }}</p>@endif
    @if (session('error'))<p class="error">{{ session('error') }}</p>@endif
    @yield('content')
</main></body></html>
