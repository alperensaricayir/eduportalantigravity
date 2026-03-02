@extends('layouts.app')

@section('title', 'Destek Talebi Detayı')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">Talep Detayı: #{{ $ticket->id }}</h2>
            <a href="{{ route('tickets.index') }}" class="btn-secondary">Geri Dön</a>
        </div>

        <!-- Origin Message -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-6">
            <div class="bg-gray-50 border-b border-gray-200 px-6 py-4 flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">{{ $ticket->subject }}</h3>
                    <p class="text-sm text-gray-500">Sizin tarafınızdan oluşturuldu -
                        {{ $ticket->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div>
                    @if($ticket->status === 'açık')
                        <span
                            class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Açık</span>
                    @elseif($ticket->status === 'işlemde')
                        <span
                            class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">İşlemde</span>
                    @elseif($ticket->status === 'kapalı')
                        <span
                            class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Kapalı</span>
                    @else
                        <span
                            class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ ucfirst($ticket->status) }}</span>
                    @endif
                </div>
            </div>
            <div class="p-6">
                <div class="prose max-w-none text-gray-700 whitespace-pre-wrap">{{ $ticket->message }}</div>

                @if($ticket->attachment)
                    <div class="mt-6 pt-4 border-t border-gray-100">
                        <p class="text-sm font-medium text-gray-900 mb-2">Ekli Dosya:</p>
                        <a href="{{ asset('storage/' . $ticket->attachment) }}" target="_blank"
                            class="inline-flex items-center text-sm text-primary-600 hover:text-primary-900">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13">
                                </path>
                            </svg>
                            Görüntüle / İndir
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Replies -->
        @if($ticket->replies->count() > 0)
            <div class="mb-8 space-y-4">
                @foreach($ticket->replies as $reply)
                    <div class="flex {{ $reply->user_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                        <div
                            class="max-w-[80%] rounded-lg p-4 {{ $reply->user_id === auth()->id() ? 'bg-primary-50 border border-primary-100' : 'bg-white border border-gray-200 shadow-sm' }}">
                            <div class="flex items-center space-x-2 mb-2">
                                <span
                                    class="text-sm font-semibold {{ $reply->user_id === auth()->id() ? 'text-primary-800' : 'text-gray-900' }}">
                                    {{ $reply->user_id === auth()->id() ? 'Siz' : ($reply->user->isAdminOrEditor() ? 'Müşteri Hizmetleri' : $reply->user->name) }}
                                </span>
                                <span class="text-xs text-gray-500">{{ $reply->created_at->format('d M H:i') }}</span>
                            </div>
                            <p class="text-gray-700 text-sm whitespace-pre-wrap">{{ $reply->message }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Reply Form -->
        @if($ticket->status !== 'kapalı')
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h4 class="text-lg font-medium text-gray-900 mb-4">Bir Yanıt Yazın</h4>
                <form action="{{ route('tickets.reply', $ticket) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <textarea name="message" rows="4" class="form-input w-full" placeholder="Mesajınızı buraya yazın..."
                            required></textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="btn-primary">Yanıt Gönder</button>
                    </div>
                </form>
            </div>
        @else
            <div class="bg-gray-50 rounded-lg border border-gray-200 p-6 text-center">
                <p class="text-gray-600">Bu destek talebi kapatılmıştır. Yeni bir sorunuz varsa lütfen <a
                        href="{{ route('tickets.create') }}" class="text-primary-600 hover:underline">yeni bir destek talebi</a>
                    oluşturun.</p>
            </div>
        @endif
    </div>
@endsection