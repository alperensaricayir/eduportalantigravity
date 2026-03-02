@extends('layouts.admin')

@section('title', 'Destek Talebi Detayı')
@section('page-title', 'Destek Talebi: #' . $ticket->id)

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2">
            <div class="card p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">{{ $ticket->subject }}</h3>
                <div class="bg-gray-50 p-4 rounded-md border border-gray-200">
                    <p class="text-gray-700 whitespace-pre-wrap">{{ $ticket->message }}</p>
                </div>
                @if($ticket->attachment)
                    <div class="mt-6">
                        <h4 class="text-md font-medium text-gray-900 mb-2">Dosya Eki</h4>
                        @if(Str::endsWith(strtolower($ticket->attachment), ['.jpg', '.jpeg', '.png']))
                            <a href="{{ asset('storage/' . $ticket->attachment) }}" target="_blank">
                                <img src="{{ asset('storage/' . $ticket->attachment) }}" alt="Ticket Attachment"
                                    class="max-w-full h-auto rounded-md shadow-sm border border-gray-200">
                            </a>
                        @else
                            <a href="{{ asset('storage/' . $ticket->attachment) }}" target="_blank"
                                class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-200">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13">
                                    </path>
                                </svg>
                                Dosyayı Görüntüle / İndir
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div>
            <div class="card p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Talep Bilgileri</h3>

                <dl class="space-y-3 mb-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Kullanıcı</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $ticket->user->name ?? 'Bilinmiyor' }}
                            ({{ $ticket->user->email ?? '' }})</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tarih</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $ticket->created_at->format('d.m.Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Mevcut Durum</dt>
                        <dd class="mt-1">
                            @if($ticket->status === 'açık')
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Açık</span>
                            @elseif($ticket->status === 'işlemde')
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">İşlemde</span>
                            @elseif($ticket->status === 'kapalı')
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Çözüldü</span>
                            @else
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ $ticket->status }}</span>
                            @endif
                        </dd>
                    </div>
                </dl>

                <form action="{{ route('admin.tickets.update', $ticket) }}" method="POST"
                    class="border-t border-gray-200 pt-4">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="status" class="form-label">Durumu Güncelle</label>
                        <select id="status" name="status" class="form-input mt-1">
                            <option value="açık" {{ $ticket->status === 'açık' ? 'selected' : '' }}>Açık</option>
                            <option value="işlemde" {{ $ticket->status === 'işlemde' ? 'selected' : '' }}>İşlemde
                            </option>
                            <option value="kapalı" {{ $ticket->status === 'kapalı' ? 'selected' : '' }}>Çözüldü (Kapat)
                            </option>
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary w-full justify-center">Güncelle</button>
                        <a href="{{ route('admin.tickets.index') }}" class="btn-secondary whitespace-nowrap">Geri Dön</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Chat History -->
        <div class="md:col-span-3 mt-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Mesajlaşma Geçmişi</h3>

            <div class="space-y-4 mb-6">
                @if($ticket->replies->count() > 0)
                    @foreach($ticket->replies as $reply)
                        <div class="flex {{ $reply->user_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                            <div
                                class="max-w-[75%] rounded-lg p-4 {{ $reply->user_id === auth()->id() ? 'bg-indigo-50 border border-indigo-100' : 'bg-white border border-gray-200 shadow-sm' }}">
                                <div class="flex items-center space-x-2 mb-2">
                                    <span
                                        class="text-sm font-semibold {{ $reply->user_id === auth()->id() ? 'text-indigo-800' : 'text-gray-900' }}">
                                        {{ $reply->user_id === auth()->id() ? 'Siz (Yetkili)' : $reply->user->name }}
                                    </span>
                                    <span class="text-xs text-gray-500">{{ $reply->created_at->format('d M H:i') }}</span>
                                </div>
                                <p class="text-gray-700 whitespace-pre-wrap">{{ $reply->message }}</p>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="bg-gray-50 rounded-lg p-4 text-center text-gray-500">Henüz bu talebe bir yanıt verilmemiş.</div>
                @endif
            </div>

            <!-- Admin Reply Form -->
            <div class="card p-6 border-t-4 border-indigo-500">
                <h4 class="text-lg font-medium text-gray-900 mb-4">Kullanıcıya Yanıt Ver</h4>
                <form action="{{ route('admin.tickets.reply', $ticket) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <textarea name="message" rows="5" class="form-input w-full bg-gray-50 focus:bg-white"
                            placeholder="Müşteriye iletmek istediğiniz mesajı buraya yazın..." required></textarea>
                        <p class="text-xs text-gray-500 mt-2">Yanıt verdiğinizde talebin durumu otomatik olarak 'İşlemde'
                            konumuna geçer.</p>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="btn-primary">
                            <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            Yanıtı Gönder
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection