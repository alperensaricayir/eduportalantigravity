@extends('layouts.admin')

@section('title', 'Dersler')
@section('page-title', $course->title . ' – Dersler')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <a href="{{ route('admin.courses.index') }}" class="btn-secondary text-sm">← Kurslara Dön</a>
        <a href="{{ route('admin.courses.lessons.create', $course) }}" class="btn-primary">+ Yeni Ders</a>
    </div>

    <div class="card overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Sıra</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Başlık</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Video</th>
                    <th class="px-5 py-3 text-right font-semibold text-gray-600">İşlemler</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @forelse($lessons as $lesson)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-gray-500">{{ $lesson->order }}</td>
                        <td class="px-5 py-3 font-medium text-gray-900">{{ $lesson->title }}</td>
                        <td class="px-5 py-3">
                            @if($lesson->video_url)
                                <a href="{{ $lesson->video_url }}" target="_blank"
                                    class="text-xs text-primary-600 hover:underline">Link ↗</a>
                            @else
                                <span class="text-gray-300 text-xs">–</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-right space-x-2">
                            <a href="{{ route('admin.courses.lessons.edit', [$course, $lesson]) }}"
                                class="text-xs text-primary-600 hover:underline">Düzenle</a>
                            <form method="POST" action="{{ route('admin.courses.lessons.destroy', [$course, $lesson]) }}"
                                class="inline" onsubmit="return confirm('Bu dersi silmek istiyor musunuz?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-red-500 hover:underline">Sil</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-8 text-center text-gray-400">
                            Bu kursa henüz ders eklenmemiş.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection