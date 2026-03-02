@extends('layouts.app')

@section('title', 'Ürünlerimiz')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-8 pl-4">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Ürünlerimiz</h2>
            <p class="mt-2 text-lg text-gray-600">3SPORTAL ayrıcalığıyla sunulan tüm ürün ve hizmetler.</p>
        </div>

        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <div
                        class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow duration-300 flex flex-col">
                        @if($product->image_path)
                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}"
                                class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                        @endif
                        <div class="p-5 flex flex-col flex-grow">
                            <h3 class="text-lg font-bold text-gray-900 truncate" title="{{ $product->name }}">{{ $product->name }}
                            </h3>
                            <p class="mt-1 flex-grow text-sm text-gray-500 line-clamp-2" title="{{ $product->description }}">
                                {{ $product->description ?? 'Açıklama bulunmuyor.' }}
                            </p>
                            <div class="mt-4 flex items-center justify-between">
                                @if($product->price > 0)
                                    <span
                                        class="text-xl font-bold text-primary-600">₺{{ number_format($product->price, 2, ',', '.') }}</span>
                                    <a href="mailto:alperen.saricayir@3sgrup.com.tr?subject={{ urlencode($product->name . ' Satın Alma Talebi') }}"
                                        class="px-3 py-1 bg-primary-600 text-white text-sm font-semibold rounded hover:bg-primary-700 transition inline-block text-center">
                                        Satın Al
                                    </a>
                                @else
                                    <span class="text-xl font-bold text-green-600">Ücretsiz</span>
                                    <a href="{{ $product->link ?? '#' }}" @if($product->link) target="_blank" @endif
                                        class="px-3 py-1 bg-green-600 text-white text-sm font-semibold rounded hover:bg-green-700 transition inline-block text-center">
                                        İncele
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @else
            <div class="bg-white p-8 rounded-lg shadow-sm text-center border border-gray-200">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Henüz ürün bulunmuyor</h3>
                <p class="mt-1 text-sm text-gray-500">Yakında yeni ürünler eklenecektir. Lütfen daha sonra tekrar kontrol edin.
                </p>
            </div>
        @endif
    </div>
@endsection