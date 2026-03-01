@extends('layouts.app')

@section('title', $course->title)
@section('meta_description', Str::limit($course->description, 160))

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="lg:grid lg:grid-cols-3 lg:gap-10">

        {{-- ─── Main Column ─── --}}
        <div class="lg:col-span-2">
            {{-- Thumbnail --}}
            <div
                class="rounded-2xl overflow-hidden mb-6 aspect-video bg-gradient-to-br from-primary-500 to-primary-800 flex items-center justify-center">
                @if($course->thumbnail)
                    <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                @else
                    <svg class="h-24 w-24 text-white opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                            d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                            d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                @endif
            </div>

            {{-- Title & meta --}}
            <div class="flex items-start justify-between mb-4">
                <h1 class="text-2xl font-bold text-gray-900">{{ $course->title }}</h1>
                @if($course->is_paid)
                    <span class="ml-4 shrink-0 bg-amber-100 text-amber-800 font-bold text-lg px-3 py-1 rounded-lg">
                        ₺{{ number_format($course->price, 2) }}
                    </span>
                @else
                    <span class="ml-4 shrink-0 bg-green-100 text-green-800 font-bold text-sm px-3 py-1 rounded-lg">
                        Ücretsiz
                    </span>
                @endif
            </div>

            <p class="text-gray-600 leading-relaxed mb-6">{{ $course->description }}</p>

            {{-- Stats --}}
            <div class="flex gap-6 text-sm text-gray-500 mb-8">
                <span>📚 {{ $lessons->count() }} ders</span>
                <span>👥 {{ $course->student_count }} öğrenci</span>
                <span>👨‍🏫 {{ $course->creator->name }}</span>
            </div>

            {{-- Lesson List Preview --}}
            <div class="card">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h2 class="font-semibold text-gray-800">Ders İçeriği</h2>
                </div>
                <ul class="divide-y divide-gray-100">
                    @forelse($lessons as $lesson)
                        <li class="px-5 py-3 flex items-center gap-3">
                            <div
                                class="h-7 w-7 rounded-full bg-primary-50 text-primary-700 flex items-center justify-center text-xs font-bold shrink-0">
                                {{ $lesson->order }}
                            </div>
                            <span class="text-sm text-gray-700">{{ $lesson->title }}</span>
                            @if($isEnrolled)
                                <a href="{{ route('lessons.show', $lesson) }}"
                                    class="ml-auto text-xs text-primary-600 hover:underline">Görüntüle →</a>
                            @else
                                <span class="ml-auto">
                                    <svg class="h-4 w-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </span>
                            @endif
                        </li>
                    @empty
                        <li class="px-5 py-4 text-sm text-gray-400">Henüz ders eklenmemiş.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- ─── Sidebar ─── --}}
        <div class="mt-8 lg:mt-0">
            <div class="card sticky top-20 p-6">
                @if($isEnrolled)
                    <div class="text-center mb-4">
                        <span
                            class="inline-flex items-center gap-1 text-green-700 bg-green-100 px-3 py-1 rounded-full text-sm font-medium">
                            ✅ Kayıtlısınız
                        </span>
                    </div>
                    @if($lessons->isNotEmpty())
                        <a href="{{ route('lessons.show', $lessons->first()) }}" class="btn-primary w-full justify-center">
                            Eğitime Başla →
                        </a>
                    @endif
                    <form method="POST" action="{{ route('enrollments.destroy', $course) }}" class="mt-3">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full text-center text-sm text-red-500 hover:text-red-700 mt-1"
                            onclick="return confirm('Kurs kaydınızı silmek istediğinizden emin misiniz?')">
                            Kaydı Sil
                        </button>
                    </form>
                @elseauth
                    <form method="POST" action="{{ route('enrollments.store', $course) }}">
                        @csrf
                        <button type="submit" class="btn-primary w-full justify-center text-base py-3">
                            @if($course->is_paid)
                                Şimdi Satın Al – ₺{{ number_format($course->price, 2) }}
                            @else
                                Ücretsiz Kaydol
                            @endif
                        </button>
                    </form>
                @else
                <a href="{{ route('login') }}" class="btn-primary w-full justify-center text-base py-3">
                    Giriş Yaparak Kaydol
                </a>
                @endauth

                <hr class="my-5">
                <ul class="text-sm space-y-2 text-gray-600">
                    <li>✔ {{ $lessons->count() }} video ders</li>
                    <li>✔ Sertifika (yakında)</li>
                    <li>✔ Ömür boyu erişim</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection