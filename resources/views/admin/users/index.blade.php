@extends('layouts.admin')

@section('title', 'Kullanıcılar / Öğrenciler')
@section('page-title', 'Kullanıcı Yönetimi')

@section('content')
    <div class="space-y-6">

        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800">Kullanıcı Listesi</h1>
            <a href="{{ route('admin.users.create') }}" class="btn-primary flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Kullanıcı Ekle
            </a>
        </div>

        {{-- Filters & Search --}}
        <div class="card p-4">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col md:flex-row gap-4 items-end">
                <div class="flex-1 w-full relative">
                    <label for="search" class="sr-only">Ara</label>
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" class="form-input pl-10"
                        placeholder="İsim veya e-posta ile ara...">
                </div>

                <div class="w-full md:w-48">
                    <label for="role" class="form-label text-xs">Rol</label>
                    <select name="role" id="role" class="form-input">
                        <option value="">Tümü</option>
                        <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>Üye</option>
                        <option value="editor" {{ request('role') == 'editor' ? 'selected' : '' }}>Editör</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Yönetici</option>
                    </select>
                </div>

                <div class="w-full md:w-32">
                    <label for="status" class="form-label text-xs">Durum</label>
                    <select name="status" id="status" class="form-input">
                        <option value="active" {{ request('status', 'active') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="trashed" {{ request('status') == 'trashed' ? 'selected' : '' }}>Silinmiş</option>
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Tümü</option>
                    </select>
                </div>

                <div class="w-full md:w-40">
                    <label for="enrolled" class="form-label text-xs">Kayıt</label>
                    <select name="enrolled" id="enrolled" class="form-input">
                        <option value="">Farketmez</option>
                        <option value="yes" {{ request('enrolled') == 'yes' ? 'selected' : '' }}>Kayıtlı</option>
                        <option value="no" {{ request('enrolled') == 'no' ? 'selected' : '' }}>Kayıtsız</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary w-full md:w-auto">Filtrele</button>

                @if(request()->anyFilled(['search', 'role', 'status', 'enrolled']))
                    <a href="{{ route('admin.users.index') }}" class="btn-secondary w-full md:w-auto text-center">Temizle</a>
                @endif
            </form>
        </div>

        {{-- Users Table --}}
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 font-semibold text-gray-900">Ad Soyad</th>
                            <th class="px-6 py-3 font-semibold text-gray-900">E-posta</th>
                            <th class="px-6 py-3 font-semibold text-gray-900">Rol</th>
                            <th class="px-6 py-3 font-semibold text-gray-900">Kayıt Tarihi</th>
                            <th class="px-6 py-3 font-semibold text-gray-900">Son Giriş</th>
                            <th class="px-6 py-3 font-semibold text-gray-900">Durum</th>
                            <th class="px-6 py-3 font-semibold text-gray-900 text-right">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($users as $user)
                            <tr class="hover:bg-gray-50 {{ $user->trashed() ? 'bg-red-50' : '' }}">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ $user->name }}
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $user->email }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($user->role === 'admin')
                                        <span class="badge-primary bg-purple-100 text-purple-700">Yönetici</span>
                                    @elseif($user->role === 'editor')
                                        <span class="badge-primary bg-blue-100 text-blue-700">Editör</span>
                                    @else
                                        <span class="badge-primary bg-gray-100 text-gray-700">Üye</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-500">
                                    {{ $user->created_at->format('d.m.Y') }}
                                </td>
                                <td class="px-6 py-4 text-gray-500">
                                    {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Hiç giriş yapmadı' }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($user->trashed())
                                        <span class="badge-error">Silinmiş</span>
                                    @else
                                        <span class="badge-success">Aktif</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                        class="text-primary-600 hover:underline">Düzenle</a>

                                    @if($user->trashed())
                                        <form id="restore-user-{{ $user->id }}" method="POST"
                                            action="{{ route('admin.users.restore', $user) }}" style="display:none;">
                                            @csrf @method('PUT')
                                        </form>
                                        <button type="button" onclick="restoreUser({{ $user->id }})"
                                            class="text-green-600 hover:underline">Geri Getir</button>
                                    @else
                                        @if(auth()->id() !== $user->id)
                                            <form id="delete-user-{{ $user->id }}" method="POST"
                                                action="{{ route('admin.users.destroy', $user) }}" style="display:none;">
                                                @csrf @method('DELETE')
                                            </form>
                                            <button type="button" onclick="deleteUser({{ $user->id }})"
                                                class="text-red-600 hover:underline">Sil</button>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                    Kullanıcı bulunamadı.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

    </div>

    <script>
        function deleteUser(id) {
            if (confirm('Bu kullanıcıyı silmek istediğinize emin misiniz? Kullanıcı çöp kutusuna taşınacaktır.')) {
                document.getElementById('delete-user-' + id).submit();
            }
        }
        function restoreUser(id) {
            if (confirm('Bu kullanıcıyı geri getirmek istediğinize emin misiniz?')) {
                document.getElementById('restore-user-' + id).submit();
            }
        }
    </script>
@endsection