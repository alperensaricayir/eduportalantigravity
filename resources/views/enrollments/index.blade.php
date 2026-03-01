@extends('layouts.app')

@section('title', 'Kurslarım')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Kurslarım</h1>

        @if($enrollments->isEmpty())
            <div class="card text-center py-20 text-gray-400">
                <svg class="mx-auto h-12 w-12 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <p class="text-lg font-medium mb-4">Henüz bir kursa kayıtlı değilsiniz.</p>
                <a href="{{ route('courses.index') }}" class="btn-primary">Kurslara Göz At</a>
            </div>
        @else
            <div class="grid sm:grid-cols-2 gap-6">
                @foreach($enrollments as $enrollment)
                    @php $course = $enrollment->course; @endphp
                    <div class="card hover:shadow-md transition">
                        <div class="h-32 bg-gradient-to-br from-primary-500 to-primary-700 overflow-hidden">
                            @if($course->thumbnail)
                                <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="p-5">
                            <h2 class="font-semibold text-gray-900">{{ $course->title }}</h2>
                            <p class="text-sm text-gray-500 mt-1">
                                Kayıt tarihi:
                                {{ $enrollment->enrolled_at?->format('d.m.Y') ?? $enrollment->created_at->format('d.m.Y') }}
                            </p>
                            <div class="mt-4 flex gap-3">
                                @if($course->lessons->isNotEmpty())
                                    <a href="{{ route('lessons.show', $course->lessons->first()) }}" class="btn-primary text-xs">Devam
                                        Et →</a>
                                @endif
                                <a href="{{ route('courses.show', $course) }}" class="btn-secondary text-xs">Kurs Detayı</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection