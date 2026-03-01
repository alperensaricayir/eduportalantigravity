@extends('layouts.admin')

@section('title', 'Dersi Düzenle')
@section('page-title', 'Dersi Düzenle: ' . $lesson->title)

@section('content')
    <div class="max-w-2xl">
        <div class="card p-6">
            <form method="POST" action="{{ route('admin.courses.lessons.update', [$course, $lesson]) }}">
                @csrf @method('PUT')
                <div class="space-y-5">
                    <div>
                        <label class="form-label" for="title">Ders Başlığı</label>
                        <input id="title" name="title" type="text" class="form-input"
                            value="{{ old('title', $lesson->title) }}" required>
                        @error('title') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label" for="content">İçerik</label>
                        <textarea id="content" name="content" rows="10" class="form-input font-mono text-xs"
                            required>{{ old('content', $lesson->content) }}</textarea>
                        @error('content') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label" for="video_url">Video URL</label>
                        <input id="video_url" name="video_url" type="url" class="form-input"
                            value="{{ old('video_url', $lesson->video_url) }}">
                        @error('video_url') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label" for="order">Sıra</label>
                        <input id="order" name="order" type="number" min="0" class="form-input w-28"
                            value="{{ old('order', $lesson->order) }}" required>
                        @error('order') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-6 flex gap-3">
                    <button type="submit" class="btn-primary">Güncelle</button>
                    <a href="{{ route('admin.courses.lessons.index', $course) }}" class="btn-secondary">İptal</a>
                </div>
            </form>
        </div>
    </div>
@endsection