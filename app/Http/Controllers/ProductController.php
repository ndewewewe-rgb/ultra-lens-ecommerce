<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json(
            Product::select(
                'products.id',
                'products.category_id',
                'products.sku',
                'products.name',
                'products.tag',
                'products.badge',
                'products.brand',
                'products.image',
                'products.image_2',
                'products.image_3',
                'products.image_4',
                'products.image_5',
                'products.price',
                'products.old_price',
                'products.discount_price',
                'products.discount_start_at',
                'products.discount_end_at',
                'products.stock',
                'products.is_available',
                'products.availability_note',
                'products.short_description',
                'products.description',
                'products.weight',
                'products.length',
                'products.width',
                'products.height',
                'products.rating',
                'products.reviews',
                'products.allow_reviews',
                'products.features',
                'products.specs',
                'products.category as category_name'
            )
            ->where('products.is_active', true)
            ->orderBy('products.id')
            ->get()
        );



        
        $query = Product::query();

        if ($search = $request->input('q')) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
        }

        $products = $query->latest()->paginate(20)->withQueryString();

        return view('admin.products.index', compact('products'));

    }

    public function show(Product $product)
    {
        // تأكد المنتج نشط
        if (!$product->is_active) {
            return response()->json(['message' => 'المنتج غير موجود'], 404);
        }

        return response()->json([
            'id'                => $product->id,
            'category_id'       => $product->category_id,
            'sku'               => $product->sku,
            'name'              => $product->name,
            'tag'               => $product->tag,
            'badge'             => $product->badge,
            'brand'             => $product->brand,
            'image'             => $product->image,
            'image_2'           => $product->image_2,
            'image_3'           => $product->image_3,
            'image_4'           => $product->image_4,
            'image_5'           => $product->image_5,
            'price'             => $product->price,
            'old_price'         => $product->old_price,
            'discount_price'    => $product->discount_price,
            'stock'             => $product->stock,
            'is_available'      => $product->is_available,
            'availability_note' => $product->availability_note,
            'short_description' => $product->short_description,
            'description'       => $product->description,
            'rating'            => $product->rating,
            'reviews'           => $product->reviews,
            'allow_reviews'     => $product->allow_reviews,
            'features'          => $product->features,
            'specs'             => $product->specs,
            'category_name'     => $product->category ?? '',
        ]);
    }



    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $product = new Product();

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data = $this->handleImages($request, $data);
        $data = $this->parseJsonFields($request, $data);

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'تم إضافة المنتج بنجاح.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateData($request, $product->id);
        $data = $this->handleImages($request, $data, $product);
        $data = $this->parseJsonFields($request, $data);

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'تم تحديث المنتج بنجاح.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return back()->with('success', 'تم حذف المنتج.');
    }

    private function validateData(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'category_id'       => ['nullable', 'exists:categories,id'],
            'sku'               => ['nullable', 'string', 'max:255'],
            'name'              => ['required', 'string', 'max:255'],
            'category'          => ['nullable', 'string', 'max:255'],
            'tag'               => ['nullable', 'string', 'max:255'],
            'badge'             => ['nullable', 'string', 'max:255'],
            'brand'             => ['nullable', 'string', 'max:255'],
            'weight'            => ['nullable', 'numeric'],
            'length'            => ['nullable', 'numeric'],
            'width'             => ['nullable', 'numeric'],
            'height'            => ['nullable', 'numeric'],
            'price'             => ['required', 'numeric', 'min:0'],
            'old_price'         => ['nullable', 'numeric', 'min:0'],
            'discount_price'    => ['nullable', 'numeric', 'min:0'],
            'discount_start_at' => ['nullable', 'date'],
            'discount_end_at'   => ['nullable', 'date'],
            'rating'            => ['nullable', 'numeric', 'min:0', 'max:5'],
            'reviews'           => ['nullable', 'integer', 'min:0'],
            'short_description' => ['nullable', 'string'],
            'description'       => ['nullable', 'string'],
            'stock'             => ['nullable', 'integer'],
            'availability_note' => ['nullable', 'string', 'max:255'],
            'allow_reviews'     => ['nullable', 'boolean'],
            'is_available'      => ['nullable', 'boolean'],
            'is_active'         => ['nullable', 'boolean'],
            'image'             => ['nullable', 'image', 'max:4096'],
            'image_2'           => ['nullable', 'image', 'max:4096'],
            'image_3'           => ['nullable', 'image', 'max:4096'],
            'image_4'           => ['nullable', 'image', 'max:4096'],
            'image_5'           => ['nullable', 'image', 'max:4096'],
        ]);
    }

    private function handleImages(Request $request, array $data, ?Product $product = null): array
    {
        foreach (['image', 'image_2', 'image_3', 'image_4', 'image_5'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = '/storage/' . $request->file($field)->store('products', 'public');
            } else {
                unset($data[$field]); // keep existing value on update
            }
        }

        // booleans default to false when checkbox unchecked
        $data['allow_reviews'] = $request->boolean('allow_reviews');
        $data['is_available']  = $request->boolean('is_available');
        $data['is_active']     = $request->boolean('is_active');

        return $data;
    }

    private function parseJsonFields(Request $request, array $data): array
    {
        // features: one per line
        $features = collect(preg_split('/\r\n|\r|\n/', (string) $request->input('features')))
            ->map(fn ($l) => trim($l))->filter()->values()->all();
        $data['features'] = $features;

        // specs: "key : value" per line
        $specs = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) $request->input('specs')) as $line) {
            $line = trim($line);
            if ($line === '' || ! str_contains($line, ':')) {
                continue;
            }
            [$k, $v] = explode(':', $line, 2);
            $specs[trim($k)] = trim($v);
        }
        $data['specs'] = $specs;

        return $data;
    }
}