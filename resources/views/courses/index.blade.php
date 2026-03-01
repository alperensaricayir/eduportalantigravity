@extends('layouts.app')

@section('title', 'Tüm Kurslar')
@section('meta_description', 'Online eğitim kurslarını keşfedin.')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- Header --}}
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-gray-900">Tüm Kurslar</h1>
            <p class="mt-2 text-gray-500">Kendinizi geliştirmek için doğru yerdesiniz.</p>
        </div>

        {{-- Grid --}}
        @if($courses->isEmpty())
            <div class="text-center py-20 text-gray-400">
                <svg class="mx-auto h-12 w-12 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-lg">Henüz kurs eklenmemiş.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($courses as $course)
                    <a href="{{ route('courses.show', $course) }}"
                        class="card group hover:shadow-md transition-shadow duration-200">
                        {{-- Thumbnail --}}
                        <div class="h-40 bg-gradient-to-br from-primary-500 to-primary-700 relative overflow-hidden">
                            @if($course->thumbnail)
                                <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="flex items-center justify-center h-full">
                                    <svg class="h-16 w-16 text-white opacity-40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                            @endif

                            {{-- Badge --}}
                            @if($course->is_paid)
                                <span
                                    class="absolute top-2 right-2 bg-amber-400 text-amber-900 text-xs font-bold px-2 py-0.5 rounded-full">
                                    ₺{{ number_format($course->price, 2) }}
                                </span>
                            @else
                                <span
                                    class="absolute top-2 right-2 bg-green-400 text-green-900 text-xs font-bold px-2 py-0.5 rounded-full">
                                    Ücretsiz
                                </span>
                            @endif
                        </div>

                        {{-- Info --}}
                        <div class="p-4">
                            <h2 class="font-semibold text-gray-900 group-hover:text-primary-600 transition line-clamp-2">
                                {{ $course->title }}
                            </h2>
                            <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ $course->description }}</p>
                            <div class="mt-3 flex items-center justify-between text-xs text-gray-400">
                                <span>{{ $course->lessons->count() }} ders</span>
                                <span>{{ $course->student_count }} öğrenci</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-10">
                {{ $courses->links() }}
            </div>
        @endif
    </div>
@endsection