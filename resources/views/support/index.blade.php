@extends('layouts.app')

@section('title', 'Destek')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-2xl font-bold mb-4">Destek Merkezi</h2>
                <p class="text-gray-600 mb-4">Sorularınız ve yaşadığınız problemler için destek ekibimizle iletişime
                    geçebilirsiniz.</p>
                @guest
                    <div class="bg-blue-50 text-blue-800 p-4 rounded-lg">
                        Destek talebi oluşturmak için lütfen <a href="{{ route('login') }}" class="font-bold underline">giriş
                            yapın</a> veya <a href="{{ route('register') }}" class="font-bold underline">kayıt olun</a>.
                    </div>
                @else
                    <a href="{{ route('tickets.create') }}" class="btn-primary inline-flex mt-4">Yeni Talep Oluştur</a>
                @endguest
            </div>
        </div>
    </div>
@endsection