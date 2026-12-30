<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>لوحة التحكم</title><link rel="stylesheet" href="{{ asset('css/style.css') }}"></head><body><main><section>
<h2>مشاريعي</h2>
@if (session('done'))<p role="status">{{ session('done') }}</p>@endif
@foreach ($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
@foreach ($works->prepend(new \App\Models\Work) as $work)
<details class="work" @if (!$work->exists) open @endif><summary>{{ $work->title ?: 'إضافة مشروع جديد' }}</summary>
<form class="form" method="post" enctype="multipart/form-data" action="{{ url('/admin/works/'.$work->id) }}">@csrf
<label>العنوان<input name="title" value="{{ $work->title }}" required></label>
<label>الوصف<textarea name="text" rows="3" required>{{ $work->text }}</textarea></label>
<label>رابط فيديو المعاينة<input type="url" name="video" value="{{ $work->video }}"></label>
<label>الصور (حتى 6، كل صورة أقل من 2MB)<input type="file" name="images[]" accept="image/*" multiple></label>
<button class="btn">حفظ</button></form>
@if ($work->exists)<form class="form" method="post" action="{{ url('/admin/works/'.$work->id) }}">@csrf @method('DELETE')<button class="btn">حذف المشروع</button></form>@endif
</details>
@endforeach
<form method="post" action="{{ url('/logout') }}">@csrf<button class="btn">خروج</button></form>
</section></main></body></html>
