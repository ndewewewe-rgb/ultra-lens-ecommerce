<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;

class HeroSlideController extends Controller
{
    public function index()
    {
        $slides = HeroSlide::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.hero.index', compact('slides'));
    }

    public function create()
    {
        $slide = new HeroSlide();

        return view('admin.hero.form', compact('slide'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data = $this->handleImage($request, $data);
        $data['is_active'] = $request->boolean('is_active');

        HeroSlide::create($data);

        return redirect()->route('admin.hero.index')->with('success', 'تم إضافة العرض بنجاح.');
    }

    public function edit(HeroSlide $slide)
    {
        return view('admin.hero.form', compact('slide'));
    }

    public function update(Request $request, HeroSlide $slide)
    {
        $data = $this->validateData($request);
        $data = $this->handleImage($request, $data, $slide);
        $data['is_active'] = $request->boolean('is_active');

        $slide->update($data);

        return redirect()->route('admin.hero.index')->with('success', 'تم تحديث العرض بنجاح.');
    }

    public function destroy(HeroSlide $slide)
    {
        $slide->delete();

        return back()->with('success', 'تم حذف العرض.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'subtitle'         => ['nullable', 'string', 'max:255'],
            'product_name'     => ['nullable', 'string', 'max:255'],
            'price'            => ['nullable', 'numeric', 'min:0'],
            'old_price'        => ['nullable', 'numeric', 'min:0'],
            'countdown_end_at' => ['nullable', 'date'],
            'sort_order'       => ['nullable', 'integer'],
            'image'            => ['nullable', 'image', 'max:4096'],
        ]);
    }

    private function handleImage(Request $request, array $data, ?HeroSlide $slide = null): array
    {
        if ($request->hasFile('image')) {
            $data['image'] = '/storage/' . $request->file('image')->store('hero', 'public');
        } else {
            unset($data['image']);
        }

        return $data;
    }
}
