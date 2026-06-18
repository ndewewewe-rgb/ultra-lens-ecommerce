@extends('admin.layout')

@section('title', $product->exists ? 'تعديل المنتج' : 'إضافة منتج')

@php
    $isEdit = $product->exists;
    $action = $isEdit ? route('admin.products.update', $product) : route('admin.products.store');
    $featuresText = is_array($product->features) ? implode("\n", $product->features) : '';
    $specsText = '';
    if (is_array($product->specs)) {
        foreach ($product->specs as $k => $v) { $specsText .= "{$k} : {$v}\n"; }
    }
@endphp

@section('content')
  <a href="{{ route('admin.products.index') }}" class="btn btn-light btn-sm" style="margin-bottom:18px;">&rarr; رجوع للمنتجات</a>

  @if ($errors->any())
    <div class="alert alert-error">يوجد أخطاء في النموذج، يرجى المراجعة.</div>
  @endif

  <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="card" style="margin-bottom:20px;">
      <div class="card-head"><h2>المعلومات الأساسية</h2></div>
      <div class="card-body">
        <div class="form-grid">
          <div class="field full">
            <label>اسم المنتج *</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
            @error('name') <div class="field-error">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label>الصنف</label>
            <select name="category_id">
              <option value="">— بدون —</option>
              @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="field">
            <label>اسم الصنف النصي (category)</label>
            <input type="text" name="category" value="{{ old('category', $product->category) }}">
          </div>
          <div class="field">
            <label>SKU</label>
            <input type="text" name="sku" value="{{ old('sku', $product->sku) }}">
          </div>
          <div class="field">
            <label>العلامة التجارية (brand)</label>
            <input type="text" name="brand" value="{{ old('brand', $product->brand) }}">
          </div>
          <div class="field">
            <label>الوسم (tag)</label>
            <input type="text" name="tag" value="{{ old('tag', $product->tag) }}">
          </div>
          <div class="field">
            <label>الشارة (badge)</label>
            <input type="text" name="badge" value="{{ old('badge', $product->badge) }}" placeholder="جديد / خصم ...">
          </div>
        </div>
      </div>
    </div>

    <div class="card" style="margin-bottom:20px;">
      <div class="card-head"><h2>التسعير والمخزون</h2></div>
      <div class="card-body">
        <div class="form-grid">
          <div class="field">
            <label>السعر *</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required>
            @error('price') <div class="field-error">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label>السعر القديم</label>
            <input type="number" step="0.01" name="old_price" value="{{ old('old_price', $product->old_price) }}">
          </div>
          <div class="field">
            <label>سعر الخصم</label>
            <input type="number" step="0.01" name="discount_price" value="{{ old('discount_price', $product->discount_price) }}">
          </div>
          <div class="field">
            <label>المخزون</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}">
          </div>
          <div class="field">
            <label>بداية الخصم</label>
            <input type="datetime-local" name="discount_start_at" value="{{ old('discount_start_at', optional($product->discount_start_at)->format('Y-m-d\TH:i')) }}">
          </div>
          <div class="field">
            <label>نهاية الخصم</label>
            <input type="datetime-local" name="discount_end_at" value="{{ old('discount_end_at', optional($product->discount_end_at)->format('Y-m-d\TH:i')) }}">
          </div>
          <div class="field">
            <label>التقييم (0-5)</label>
            <input type="number" step="0.1" max="5" name="rating" value="{{ old('rating', $product->rating) }}">
          </div>
          <div class="field">
            <label>عدد المراجعات</label>
            <input type="number" name="reviews" value="{{ old('reviews', $product->reviews) }}">
          </div>
          <div class="field">
            <label>ملاحظة التوفر</label>
            <input type="text" name="availability_note" value="{{ old('availability_note', $product->availability_note) }}">
          </div>
        </div>
      </div>
    </div>

    <div class="card" style="margin-bottom:20px;">
      <div class="card-head"><h2>الأبعاد والوزن</h2></div>
      <div class="card-body">
        <div class="form-grid">
          <div class="field"><label>الوزن</label><input type="number" step="0.01" name="weight" value="{{ old('weight', $product->weight) }}"></div>
          <div class="field"><label>الطول</label><input type="number" step="0.01" name="length" value="{{ old('length', $product->length) }}"></div>
          <div class="field"><label>العرض</label><input type="number" step="0.01" name="width" value="{{ old('width', $product->width) }}"></div>
          <div class="field"><label>الارتفاع</label><input type="number" step="0.01" name="height" value="{{ old('height', $product->height) }}"></div>
        </div>
      </div>
    </div>

    <div class="card" style="margin-bottom:20px;">
      <div class="card-head"><h2>الصور</h2></div>
      <div class="card-body">
        <div class="form-grid">
          @foreach (['image' => 'الصورة الرئيسية', 'image_2' => 'صورة 2', 'image_3' => 'صورة 3', 'image_4' => 'صورة 4', 'image_5' => 'صورة 5'] as $field => $label)
            <div class="field">
              <label>{{ $label }}</label>
              @if ($product->$field)
                <img class="thumb" src="{{ $product->$field }}" alt="" style="margin-bottom:8px;width:70px;height:70px;">
              @endif
              <input type="file" name="{{ $field }}" accept="image/*">
              <div class="hint">اترك الحقل فارغاً للإبقاء على الصورة الحالية.</div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <div class="card" style="margin-bottom:20px;">
      <div class="card-head"><h2>الوصف والمواصفات</h2></div>
      <div class="card-body">
        <div class="form-grid">
          <div class="field full">
            <label>وصف مختصر</label>
            <textarea name="short_description">{{ old('short_description', $product->short_description) }}</textarea>
          </div>
          <div class="field full">
            <label>الوصف الكامل</label>
            <textarea name="description" style="min-height:140px;">{{ old('description', $product->description) }}</textarea>
          </div>
          <div class="field">
            <label>المميزات (features)</label>
            <textarea name="features" placeholder="ميزة في كل سطر">{{ old('features', $featuresText) }}</textarea>
            <div class="hint">اكتب ميزة واحدة في كل سطر.</div>
          </div>
          <div class="field">
            <label>المواصفات (specs)</label>
            <textarea name="specs" placeholder="الدقة : 4K">{{ old('specs', $specsText) }}</textarea>
            <div class="hint">كل سطر بالصيغة: المفتاح : القيمة</div>
          </div>
        </div>
      </div>
    </div>

    <div class="card" style="margin-bottom:20px;">
      <div class="card-head"><h2>الإعدادات</h2></div>
      <div class="card-body">
        <div style="display:flex;flex-direction:column;gap:14px;">
          <div class="checkbox-row">
            <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $product->exists ? $product->is_active : true))>
            <label for="is_active" style="margin:0">المنتج مفعّل وظاهر بالموقع</label>
          </div>
          <div class="checkbox-row">
            <input type="checkbox" id="is_available" name="is_available" value="1" @checked(old('is_available', $product->exists ? $product->is_available : true))>
            <label for="is_available" style="margin:0">متوفر للبيع</label>
          </div>
          <div class="checkbox-row">
            <input type="checkbox" id="allow_reviews" name="allow_reviews" value="1" @checked(old('allow_reviews', $product->exists ? $product->allow_reviews : true))>
            <label for="allow_reviews" style="margin:0">السماح بالمراجعات</label>
          </div>
        </div>
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn">{{ $isEdit ? 'حفظ التعديلات' : 'إضافة المنتج' }}</button>
      <a href="{{ route('admin.products.index') }}" class="btn btn-light">إلغاء</a>
    </div>
  </form>
@endsection
