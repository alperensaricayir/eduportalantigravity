@extends('layouts.admin')

@section('title', 'İş İlanını Düzenle')
@section('page-title', 'İş İlanını Düzenle: ' . $job->title)

@section('content')
<div class="max-w-2xl">
    <div class="card p-6">
        <form method="POST" action="{{ route('admin.jobs.update', $job) }}">
            @csrf
            @method('PUT')

            <div class="space-y-5">
                <div>
                    <label class="form-label" for="title">Pozisyon / Başlık <span class="text-red-500">*</span></label>
                    <input id="title" name="title" type="text" class="form-input" value="{{ old('title', $job->title) }}" required>
                    @error('title') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label" for="company">Şirket Adı <span class="text-red-500">*</span></label>
                    <input id="company" name="company" type="text" class="form-input" value="{{ old('company', $job->company) }}" required>
                    @error('company') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label" for="location">Lokasyon (Şehir veya Uzaktan) <span class="text-red-500">*</span></label>
                    <input id="location" name="location" type="text" class="form-input" value="{{ old('location', $job->location) }}" required>
                    @error('location') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label" for="description">Açıklama / Detaylar</label>
                    <textarea id="description" name="description" rows="5" class="form-input">{{ old('description', $job->description) }}</textarea>
                    @error('description') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label" for="apply_link">Başvuru Linki (https://...)</label>
                    <input id="apply_link" name="apply_link" type="url" class="form-input" value="{{ old('apply_link', $job->apply_link) }}" placeholder="Dış başvuru adresi">
                    <p class="mt-1 text-xs text-gray-500">Kullanıcılar "Başvur" dediğinde bu link açılır. Boşsa hiçbir şey yapmaz.</p>
                    @error('apply_link') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input id="is_active" name="is_active" type="checkbox" value="1"
                               class="rounded border-gray-300 text-primary-600 focus:ring-primary-500"
                               {{ old('is_active', $job->is_active) ? 'checked' : '' }}>
                        <span class="text-sm font-medium text-gray-700">Aktif (Kullanıcılar Görebilir)</span>
                    </label>
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <button type="submit" class="btn-primary">Değişiklikleri Kaydet</button>
                <a href="{{ route('admin.jobs.index') }}" class="btn-secondary">İptal</a>
            </div>
        </form>
    </div>
</div>
@endsection