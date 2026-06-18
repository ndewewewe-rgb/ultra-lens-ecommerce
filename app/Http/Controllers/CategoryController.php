<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // API Endpoint - للفرونتاند
    public function getCategories()
    {
        $categories = Category::where('is_active', true)->get();

        // خريطة الأيقونات
        $iconMap = [
            'كاميرات المراقبة' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M23 7l-7 5 7 5V7z"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>',
            'أجهزة اللابتوب' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="2" y="4" width="20" height="13" rx="2"/><path d="M2 20h20"/></svg>',
            'أجهزة DVR / NVR' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="6" width="18" height="12" rx="2"/><circle cx="7" cy="12" r="1.5"/><path d="M12 10h6M12 14h6"/></svg>',
            'أنظمة الأمان' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 2L3 7v6c0 5 3.5 7.5 9 9 5.5-1.5 9-4 9-9V7l-9-5z"/></svg>',
            'خدمات الصيانة' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M14.7 6.3a4 4 0 00-5.4 5.4l-6 6 2.6 2.6 6-6a4 4 0 005.4-5.4l-2.5 2.5-1.7-.4-.4-1.7 2.5-2.5z"/></svg>',
            'الشبكات' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 17l6-6-6-6M12 19h8"/></svg>',
            'الإكسسوارات' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>',
            'الكابلات والتمديد' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M9 3v18M15 3v18M3 9h18M3 15h18"/></svg>',
        ];

        // إضافة الأيقونة لكل تصنيف
        foreach ($categories as $category) {
            $category->icon = $iconMap[$category->name] ?? '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="10"/><path d="M12 8v8M8 12h8"/></svg>';
        }

        return response()->json($categories);
    }

    // Admin Panel - قائمة الأصناف
    public function index()
    {
        $categories = Category::withCount('products')->latest()->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $category = new Category();
        return view('admin.categories.form', compact('category'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data = $this->handleImage($request, $data);
        $data['slug'] = $this->makeSlug($data['name'], $data['slug'] ?? null);
        $data['is_active'] = $request->boolean('is_active');

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'تم إضافة الصنف بنجاح.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $this->validateData($request, $category->id);
        $data = $this->handleImage($request, $data, $category);
        $data['slug'] = $this->makeSlug($data['name'], $data['slug'] ?? null, $category->id);
        $data['is_active'] = $request->boolean('is_active');

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'تم تحديث الصنف بنجاح.');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return back()->with('success', 'تم حذف الصنف.');
    }

    private function validateData(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'slug'        => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'max:4096'],
        ]);
    }

    private function handleImage(Request $request, array $data, ?Category $category = null): array
    {
        if ($request->hasFile('image')) {
            $data['image'] = '/storage/' . $request->file('image')->store('categories', 'public');
        } else {
            unset($data['image']);
        }

        return $data;
    }

    private function makeSlug(string $name, ?string $slug, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug ?: $name) ?: Str::random(8);
        $candidate = $base;
        $i = 1;

        while (Category::where('slug', $candidate)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $candidate = $base . '-' . $i++;
        }

        return $candidate;
    }
}
