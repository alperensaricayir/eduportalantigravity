@extends('layouts.app')

@section('title', 'Ödeme')

@section('content')
    <div class="max-w-lg mx-auto px-4 py-16 text-center">
        <div class="card p-10">
            <div class="h-16 w-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="h-8 w-8 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Ödeme Sayfası</h1>
            <p class="text-gray-500 mb-4">
                <strong>{{ $course->title }}</strong> — ₺{{ number_format($course->price, 2) }}
            </p>
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-sm text-yellow-800 mb-6">
                💳 Ödeme entegrasyonu (Stripe / iyzico) yakında aktif olacak.
            </div>
            <a href="{{ route('courses.show', $course) }}" class="btn-secondary w-full justify-center">
                ← Kursa Geri Dön
            </a>
        </div>
    </div>
@endsection