@extends('layouts.admin')

@section('title', 'Ürünü Düzenle')
@section('page-title', 'Ürünü Düzenle: ' . $product->name)

@section('content')
<div class="max-w-2xl">
    <div class="card p-6">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="space-y-5">
                <div>
                    <label class="form-label" for="name">Ürün Adı <span class="text-red-500">*</span></label>
                    <input id="name" name="name" type="text" class="form-input" value="{{ old('name', $product->name) }}" required>
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label" for="price">Fiyat (₺)</label>
                    <input id="price" name="price" type="number" step="0.01" min="0" class="form-input" value="{{ old('price', $product->price) }}">
                    <p class="mt-1 text-xs text-gray-500">Opsiyonel. Boş bırakırsanız veya 0 girerseniz "Ücretsiz" görünür.</p>
                    @error('price') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label" for="link">Satın Alma Linki</label>
                    <input id="link" name="link" type="url" class="form-input" value="{{ old('link', $product->link) }}" placeholder="https://ornek.com">
                    <p class="mt-1 text-xs text-gray-500">Opsiyonel. Kullanıcılar satın al dediğinde bu sayfaya yönlendirilir.</p>
                    @error('link') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label" for="description">Açıklama</label>
                    <textarea id="description" name="description" rows="4" class="form-input">{{ old('description', $product->description) }}</textarea>
                    @error('description') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label" for="image">Ürün Görseli</label>
                    @if($product->image_path)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="Mevcut Görsel" class="h-32 rounded object-cover">
                            <p class="text-xs text-gray-500 mt-1">Mevcut görsel. Değiştirmek istemiyorsanız boş bırakın.</p>
                        </div>
                    @endif
                    <input id="image" name="image" type="file" accept="image/jpeg, image/png, image/webp"
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4
                                  file:rounded-lg file:border-0 file:text-sm file:font-medium
                                  file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                    <p class="mt-1 text-xs text-gray-500">Maksimum 10MB. JPG/PNG/WEBP.</p>
                    @error('image') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input id="is_active" name="is_active" type="checkbox" value="1"
                               class="rounded border-gray-300 text-primary-600 focus:ring-primary-500"
                               {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                        <span class="text-sm font-medium text-gray-700">Satışa Açık (Aktif)</span>
                    </label>
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <button type="submit" class="btn-primary">Değişiklikleri Kaydet</button>
                <a href="{{ route('admin.products.index') }}" class="btn-secondary">İptal</a>
            </div>
        </form>
    </div>
</div>
@endsection