@extends('layouts.admin')

@section('title', 'Duyuru Düzenle')
@section('page-title', 'Duyuru Düzenle')

@section('content')
<div class="max-w-2xl">
    <div class="card p-6">
        <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}">
            @csrf
            @method('PUT')

            <div class="space-y-5">
                <div>
                    <label class="form-label" for="title">Başlık <span class="text-red-500">*</span></label>
                    <input id="title" name="title" type="text" class="form-input" value="{{ old('title', $announcement->title) }}" required>
                    @error('title') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label" for="content">İçerik <span class="text-red-500">*</span></label>
                    <textarea id="content" name="content" rows="6" class="form-input" required>{{ old('content', $announcement->content) }}</textarea>
                    @error('content') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input id="is_active" name="is_active" type="checkbox" value="1"
                               class="rounded border-gray-300 text-primary-600 focus:ring-primary-500"
                               {{ old('is_active', $announcement->is_active) ? 'checked' : '' }}>
                        <span class="text-sm font-medium text-gray-700">Aktif (Kullanıcılar Görebilir)</span>
                    </label>
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <button type="submit" class="btn-primary">Değişiklikleri Kaydet</button>
                <a href="{{ route('admin.announcements.index') }}" class="btn-secondary">İptal</a>
            </div>
        </form>
    </div>
</div>
@endsection