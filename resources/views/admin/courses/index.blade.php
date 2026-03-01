@extends('layouts.admin')

@section('title', 'Kurslar')
@section('page-title', 'Kurs Yönetimi')

@section('content')
    <div class="flex justify-end mb-4">
        <a href="{{ route('admin.courses.create') }}" class="btn-primary">+ Yeni Kurs</a>
    </div>

    <div class="card overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">#</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Başlık</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Ücretli</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Fiyat</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Kayıt</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Tarih</th>
                    <th class="px-5 py-3 text-right font-semibold text-gray-600">İşlemler</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @forelse($courses as $course)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-gray-400">{{ $course->id }}</td>
                        <td class="px-5 py-3 font-medium text-gray-900">{{ $course->title }}</td>
                        <td class="px-5 py-3">
                            @if($course->is_paid)
                                <span
                                    class="bg-amber-100 text-amber-800 text-xs font-medium px-2 py-0.5 rounded-full">Ücretli</span>
                            @else
                                <span
                                    class="bg-green-100 text-green-800 text-xs font-medium px-2 py-0.5 rounded-full">Ücretsiz</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-gray-600">{{ $course->is_paid ? '₺' . number_format($course->price, 2) : '–' }}
                        </td>
                        <td class="px-5 py-3 text-gray-600">{{ $course->enrollments_count }}</td>
                        <td class="px-5 py-3 text-gray-400">{{ $course->created_at->format('d.m.Y') }}</td>
                        <td class="px-5 py-3 text-right space-x-2">
                            <a href="{{ route('admin.courses.lessons.index', $course) }}"
                                class="text-xs text-purple-600 hover:underline">Dersler</a>
                            <a href="{{ route('admin.courses.edit', $course) }}"
                                class="text-xs text-primary-600 hover:underline">Düzenle</a>
                            <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" class="inline"
                                onsubmit="return confirm('Bu kursu silmek istediğinizden emin misiniz?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-red-500 hover:underline">Sil</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-gray-400">Henüz kurs eklenmemiş.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-4">{{ $courses->links() }}</div>
    </div>
@endsection