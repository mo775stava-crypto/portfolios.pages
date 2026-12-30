<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>لوحة التحكم</title><link rel="stylesheet" href="{{ asset('css/style.css') }}"></head><body><main><section>
<h2>دخول لوحة التحكم</h2>
@error('email')<p role="alert">{{ $message }}</p>@enderror
<form class="form" method="post" action="{{ url('/login') }}">@csrf
<label>البريد<input type="email" name="email" required></label>
<label>كلمة المرور<input type="password" name="password" required></label>
<button class="btn">دخول</button></form>
</section></main></body></html>
