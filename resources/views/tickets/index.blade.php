@extends('layouts.app')

@section('title', 'Destek Taleplerim')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">Destek Taleplerim</h2>
            <a href="{{ route('tickets.create') }}" class="btn-primary">Yeni Talep</a>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <p class="text-gray-600">Henüz oluşturulmuş bir destek talebiniz bulunmuyor.</p>
            </div>
        </div>
    </div>
@endsection