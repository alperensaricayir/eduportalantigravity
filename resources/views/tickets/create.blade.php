@extends('layouts.app')

@section('title', 'Yeni Destek Talebi')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-2xl font-bold mb-6">Yeni Destek Talebi Oluştur</h2>

                <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label for="subject" class="block text-sm font-medium text-gray-700">Konu</label>
                        <input type="text" name="subject" id="subject"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500"
                            required>
                    </div>

                    <div class="mb-4">
                        <label for="message" class="block text-sm font-medium text-gray-700">Mesajınız</label>
                        <textarea name="message" id="message" rows="5"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500"
                            required></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="attachment" class="block text-sm font-medium text-gray-700">Dosya Eki (Opsiyonel - Resim
                            veya PDF)</label>
                        <input type="file" name="attachment" id="attachment" accept=".jpg,.jpeg,.png,.pdf"
                            class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100" />
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('tickets.index') }}" class="btn-secondary mr-2">İptal</a>
                        <button type="submit" class="btn-primary">Gönder</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection