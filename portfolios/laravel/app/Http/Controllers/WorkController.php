<?php

namespace App\Http\Controllers;

use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WorkController extends Controller
{
    public function index()
    {
        return view('admin.index', ['works' => Work::latest()->get()]);
    }

    public function save(Request $request, ?Work $work = null)
    {
        $data = $request->validate([
            'title' => 'required|string|max:120',
            'text' => 'required|string|max:1000',
            'video' => 'nullable|url:https|max:255',
            'images' => 'nullable|array|max:6',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $work ??= new Work();
        unset($data['images']);

        if ($request->hasFile('images')) {
            Storage::disk('public')->delete($work->images ?? []);
            $data['images'] = array_map(fn ($f) => $f->store('works', 'public'), $request->file('images'));
        }
        $work->fill($data)->save();

        return redirect('/admin')->with('done', 'تم الحفظ');
    }

    public function destroy(Work $work)
    {
        Storage::disk('public')->delete($work->images ?? []);
        $work->delete();

        return redirect('/admin')->with('done', 'تم الحذف');
    }
}
