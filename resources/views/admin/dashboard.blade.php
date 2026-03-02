@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        @php
            $metrics = [
                ['label' => 'Toplam Kurs', 'value' => $stats['total_courses'], 'color' => 'bg-blue-500', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
                ['label' => 'Toplam Öğrenci', 'value' => $stats['total_students'], 'color' => 'bg-green-500', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                ['label' => 'Toplam Kayıt', 'value' => $stats['total_enrollments'], 'color' => 'bg-purple-500', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                ['label' => 'Destek Talepleri', 'value' => $stats['total_tickets'] ?? 0, 'color' => 'bg-red-500', 'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z'],
            ];
        @endphp

        @foreach($metrics as $m)
            <div class="card flex items-center gap-4 p-5">
                <div class="h-12 w-12 {{ $m['color'] }} rounded-xl flex items-center justify-center shrink-0">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $m['icon'] }}" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">{{ $m['label'] }}</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($m['value']) }}</p>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Recent rows --}}
    <div class="grid lg:grid-cols-3 gap-6">
        {{-- Recent Courses --}}
        <div class="card">
            <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
                <h2 class="font-semibold text-gray-800">Son Kurslar</h2>
                <a href="{{ route('admin.courses.index') }}" class="text-xs text-primary-600 hover:underline">Tümü →</a>
            </div>
            <ul class="divide-y divide-gray-100">
                @foreach($recentCourses as $course)
                    <li class="px-5 py-3 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $course->title }}</p>
                            <p class="text-xs text-gray-400">{{ $course->is_paid ? '₺' . $course->price : 'Ücretsiz' }}</p>
                        </div>
                        <a href="{{ route('admin.courses.edit', $course) }}"
                            class="text-xs text-primary-600 hover:underline">Düzenle</a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Recent Enrollments --}}
        <div class="card">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-800">Son Kayıtlar</h2>
            </div>
            <ul class="divide-y divide-gray-100">
                @foreach($recentEnrollments as $enrollment)
                    <li class="px-5 py-3">
                        <p class="text-sm font-medium text-gray-800">{{ $enrollment->user->name }}</p>
                        <p class="text-xs text-gray-400">{{ $enrollment->course->title }} —
                            {{ $enrollment->created_at->diffForHumans() }}
                        </p>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Recent Tickets --}}
        <div class="card flex flex-col h-full">
            <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center shrink-0">
                <h2 class="font-semibold text-gray-800">Son Destek Talepleri</h2>
                <a href="{{ route('admin.tickets.index') }}" class="text-xs text-primary-600 hover:underline">Tümü →</a>
            </div>
            <ul class="divide-y divide-gray-100 flex-1 overflow-y-auto">
                @if(isset($recentTickets) && $recentTickets->count() > 0)
                    @foreach($recentTickets as $ticket)
                        <li class="px-5 py-3 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-800">
                                    {{ \Illuminate\Support\Str::limit($ticket->subject, 30) }}</p>
                                <p class="text-xs text-gray-400">
                                    {{ $ticket->user->name ?? 'Bilinmiyor' }} —
                                    @if($ticket->status === 'açık')
                                        <span class="text-yellow-600 font-medium">Açık</span>
                                    @elseif($ticket->status === 'işlemde')
                                        <span class="text-blue-600 font-medium">İşlemde</span>
                                    @elseif($ticket->status === 'kapalı')
                                        <span class="text-green-600 font-medium">Çözüldü</span>
                                    @else
                                        <span class="text-gray-600 font-medium">{{ ucfirst($ticket->status) }}</span>
                                    @endif
                                </p>
                            </div>
                            <a href="{{ route('admin.tickets.show', $ticket) }}"
                                class="text-xs text-primary-600 hover:underline text-right shrink-0">İncele</a>
                        </li>
                    @endforeach
                @else
                    <li class="px-5 py-3 text-sm text-gray-500 text-center">Talep bulunmuyor.</li>
                @endif
            </ul>
        </div>
    </div>
@endsection