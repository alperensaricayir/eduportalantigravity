@extends('layouts.app')

@section('title', 'İş Fırsatları')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-8 pl-4">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Kariyer Fırsatları</h2>
            <p class="mt-2 text-lg text-gray-600">Sektörün önde gelen firmalarında kariyerinize yön verecek güncel iş
                ilanları.</p>
        </div>

        @if($jobs->count() > 0)
            <div class="space-y-4">
                @foreach($jobs as $job)
                    <div
                        class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-300">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-indigo-700">{{ $job->title }}</h3>
                                <p class="text-md font-medium text-gray-900 mt-1">{{ $job->company }}</p>

                                <div class="mt-2 flex items-center text-sm text-gray-500 gap-4">
                                    <div class="flex items-center">
                                        <svg class="flex-shrink-0 mr-1.5 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        {{ $job->location }}
                                    </div>
                                    <div class="flex items-center">
                                        <svg class="flex-shrink-0 mr-1.5 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        İlan Tarihi: {{ $job->created_at->format('d/m/Y') }}
                                    </div>
                                </div>
                            </div>
                            <div class="ml-4 shrink-0">
                                @if($job->apply_link)
                                    <a href="{{ $job->apply_link }}" target="_blank"
                                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        Başvur
                                    </a>
                                @else
                                    <a href="#" onclick="alert('Bu ilan için başvuru linki eklenmemiş.'); return false;"
                                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-gray-500 bg-gray-100 hover:bg-gray-200 cursor-not-allowed">
                                        Başvur
                                    </a>
                                @endif
                            </div>
                        </div>
                        @if($job->description)
                            <div class="mt-4 pt-4 border-t border-gray-100 text-sm text-gray-600 whitespace-pre-wrap">
                                {{ $job->description }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
            <div class="mt-6">
                {{ $jobs->links() }}
            </div>
        @else
            <div class="bg-white p-8 rounded-lg shadow-sm text-center border border-gray-200">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Şu anda aktif ilan bulunmuyor</h3>
                <p class="mt-1 text-sm text-gray-500">Firmalar yakında yeni personel arayışlarını burada yayınlayacaktır.</p>
            </div>
        @endif
    </div>
@endsection