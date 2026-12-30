<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta http-equiv="Content-Security-Policy" content="default-src 'self'; style-src 'self' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; img-src 'self' data:; script-src 'self'; object-src 'none'; base-uri 'self'; form-action 'none'">
<meta name="referrer" content="strict-origin-when-cross-origin">
<title>عبدالله محمد | مطور ويب وأتمتة وتفريغ صوتي</title>
<meta name="description" content="تطوير المواقع والتطبيقات، أتمتة المهام ببايثون، والتفريغ الصوتي.">
<link href="https://fonts.googleapis.com/css2?family=Aref+Ruqaa:wght@400;700&family=IBM+Plex+Sans+Arabic:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="bar"><strong>{{ config('portfolio.name') }}</strong>
<nav><a href="#skills">مهاراتي</a>@if ($works->count())<a href="#works">أعمالي</a>@endif<a href="#contact">تواصل</a></nav></header>
<main>
<section class="hero">
<div><h1>أبني مواقع وتطبيقات تعمل بسرعة وتوفر وقتك</h1>
<p>مطور ويب متخصص في بناء وتطوير المواقع والتطبيقات، وأتمتة المهام المتكررة باستخدام بايثون، مع خدمة التفريغ الصوتي الدقيق.</p>
<a class="btn" href="#skills">تعرّف على خدماتي</a></div>
<img src="{{ asset('img/desk.svg') }}" alt="مكتب عليه حاسوب محمول وشاشة وهاتف ومزهرية ورد" width="600" height="440">
</section>
<section id="skills"><h2>مهاراتي</h2>
@foreach (config('portfolio.skills') as $skill)
<article class="skill {{ $skill['style'] }}"><img src="{{ asset($skill['image']) }}" alt="{{ $skill['title'] }}" width="400" height="280" loading="lazy">
<div><h3>{{ $skill['title'] }}</h3><p>{{ $skill['text'] }}</p>
<ul>@foreach ($skill['points'] as $point)<li>{{ $point }}</li>@endforeach</ul></div></article>
@endforeach
</section>
@if ($works->count())
<section id="works"><h2>أعمالي</h2><div class="grid">
@foreach ($works as $work)
<article class="work">@foreach ($work->images ?? [] as $image)<img src="{{ asset('storage/'.$image) }}" alt="{{ $work->title }}" loading="lazy">@endforeach
<div><h3>{{ $work->title }}</h3><p>{{ $work->text }}</p>
@if ($work->video)<a class="btn" href="{{ $work->video }}" target="_blank" rel="noopener noreferrer">شاهد المعاينة</a>@endif</div></article>
@endforeach
</div></section>
@endif
<section id="contact"><h2>تواصل معي</h2><div class="row">
@foreach (config('portfolio.social') as $key => $item)
@if ($item['url'])<a class="btn {{ $key }}" href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer">{{ $item['label'] }}</a>@endif
@endforeach
</div><h3>حساباتي في المنصات</h3><div class="row">
@foreach (config('portfolio.platforms') as $label => $url)
@if ($url)<a class="btn line" href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $label }}</a>@endif
@endforeach
</div></section>
</main>
<footer>جميع الحقوق محفوظة <span id="year"></span></footer>
<script src="{{ asset('js/main.js') }}" defer></script>
</body></html>
