@extends('layouts.admin')

@section('title', 'Kursu Düzenle')
@section('page-title', 'Kursu Düzenle: '.$course->title)

@section('content')
<div class="max-w-2xl">
    <div class="card p-6">
        <form method="POST" action="{{ route('admin.courses.update', $course) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="space-y-5">
                <div>
                    <label class="form-label" for="title">Kurs Başlığı</label>
                    <input id="title" name="title" type="text" class="form-input"
                           value="{{ old('title', $course->title) }}" required>
                    @error('title') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label" for="description">Açıklama</label>
                    <textarea id="description" name="description" rows="4" class="form-input" required>{{ old('description', $course->description) }}</textarea>
                    @error('description') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div x-data="{ isPaid: {{ old('is_paid', $course->is_paid) ? 'true' : 'false' }} }">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_paid" value="0">
                        <input id="is_paid" name="is_paid" type="checkbox" value="1"
                               x-model="isPaid"
                               class="rounded border-gray-300 text-primary-600 focus:ring-primary-500"
                               {{ old('is_paid', $course->is_paid) ? 'checked' : '' }}>
                        <span class="text-sm font-medium text-gray-700">Ücretli Kurs</span>
                    </label>
                    <div x-show="isPaid" class="mt-3">
                        <label class="form-label" for="price">Fiyat (₺)</label>
                        <input id="price" name="price" type="number" step="0.01" min="0"
                               class="form-input" value="{{ old('price', $course->price) }}">
                        @error('price') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="form-label">Mevcut Görsel</label>
                    @if($course->thumbnail)
                        <img src="{{ $course->thumbnail_url }}" alt="thumbnail"
                             class="h-24 rounded-lg object-cover mb-2">
                    @else
                        <p class="text-xs text-gray-400 mb-2">Görsel yok.</p>
                    @endif
                    <label class="form-label" for="thumbnail">Yeni Görsel Yükle</label>
                    <input id="thumbnail" name="thumbnail" type="file" accept="image/jpeg, image/png, image/webp"
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4
                                  file:rounded-lg file:border-0 file:text-sm file:font-medium
                                  file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                    <p class="mt-1 text-xs text-gray-500">Maksimum 10MB. JPG/PNG/WEBP.</p>
                    @error('thumbnail') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <button type="submit" class="btn-primary">Güncelle</button>
                <a href="{{ route('admin.courses.index') }}" class="btn-secondary">İptal</a>
            </div>
        </form>
    </div>
</div>
@endsection
