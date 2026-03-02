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
                            @if($ticket->status === 'open')
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Açık</span>
                            @elseif($ticket->status === 'in_progress')
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">İşlemde</span>
                            @else
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Çözüldü</span>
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
                            <option value="open" {{ $ticket->status === 'open' ? 'selected' : '' }}>Açık</option>
                            <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>İşlemde
                            </option>
                            <option value="closed" {{ $ticket->status === 'closed' ? 'selected' : '' }}>Çözüldü (Kapat)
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
    </div>
@endsection