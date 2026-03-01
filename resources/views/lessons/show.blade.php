@extends('layouts.app')

@section('title', $lesson->title)

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="lg:grid lg:grid-cols-4 lg:gap-8">

            {{-- ─── Sidebar: Lesson List ─── --}}
            <aside class="lg:col-span-1 mb-6 lg:mb-0">
                <div class="card sticky top-20">
                    <div class="px-4 py-3 border-b border-gray-100">
                        <a href="{{ route('courses.show', $course) }}" class="text-xs text-primary-600 hover:underline">←
                            Kursa Dön</a>
                        <h2 class="font-semibold text-gray-800 mt-1 text-sm leading-snug">{{ $course->title }}</h2>
                    </div>
                    <ul class="divide-y divide-gray-100 max-h-[60vh] overflow-y-auto">
                        @foreach($lessons as $ls)
                            <li>
                                <a href="{{ route('lessons.show', $ls) }}"
                                    class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition
                                              {{ $ls->id === $lesson->id ? 'bg-primary-50 border-l-4 border-primary-600' : '' }}">
                                    <div
                                        class="h-6 w-6 rounded-full flex items-center justify-center text-xs font-bold shrink-0
                                                    {{ $ls->id === $lesson->id ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-500' }}">
                                        {{ $ls->order }}
                                    </div>
                                    <span
                                        class="text-sm {{ $ls->id === $lesson->id ? 'font-semibold text-primary-700' : 'text-gray-700' }} line-clamp-2">
                                        {{ $ls->title }}
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>

            {{-- ─── Main: Lesson Content ─── --}}
            <main class="lg:col-span-3">
                <div class="card p-6 sm:p-8">
                    <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ $lesson->title }}</h1>

                    {{-- Video embed --}}
                    @if($lesson->video_url)
                        <div class="mb-6 aspect-video rounded-xl overflow-hidden bg-black">
                            <iframe src="{{ $lesson->video_url }}" class="w-full h-full" allowfullscreen
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture">
                            </iframe>
                        </div>
                    @endif

                    {{-- Rich text content --}}
                    <div class="prose prose-sm sm:prose max-w-none text-gray-700">
                        {!! $lesson->content !!}
                    </div>

                    {{-- Progress & Navigation --}}
                    <div class="mt-8 flex items-center justify-between border-t border-gray-100 pt-6">
                        {{-- Previous --}}
                        @if($prev = $lesson->previousLesson())
                            <a href="{{ route('lessons.show', $prev) }}" class="btn-secondary">
                                ← Önceki Ders
                            </a>
                        @else
                            <span></span>
                        @endif

                        {{-- Mark complete --}}
                        <button id="complete-btn" data-lesson="{{ $lesson->id }}" class="{{ $progress->is_completed ? 'btn-secondary opacity-50 cursor-default' : 'btn-primary' }}
                                       px-5">
                            @if($progress->is_completed)
                                ✅ Tamamlandı
                            @else
                                Tamamlandı Olarak İşaretle
                            @endif
                        </button>

                        {{-- Next --}}
                        @if($next = $lesson->nextLesson())
                            <a href="{{ route('lessons.show', $next) }}" class="btn-primary">
                                Sonraki Ders →
                            </a>
                        @else
                            <span class="text-sm text-green-600 font-medium">🎉 Son ders!</span>
                        @endif
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        document.getElementById('complete-btn')?.addEventListener('click', function () {
            const btn = this;
            const lessonId = btn.dataset.lesson;

            if (btn.classList.contains('opacity-50')) return;

            fetch(`/lessons/${lessonId}/complete`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                },
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        btn.textContent = '✅ Tamamlandı';
                        btn.classList.remove('btn-primary');
                        btn.classList.add('btn-secondary', 'opacity-50', 'cursor-default');
                    }
                });
        });
    </script>
@endsection