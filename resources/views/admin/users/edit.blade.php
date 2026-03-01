@extends('layouts.admin')

@section('title', 'Kullanıcı Düzenle')
@section('page-title', 'Kullanıcı Düzenle: ' . $user->name)

@section('content')
    <div class="flex flex-col lg:flex-row gap-6">

        {{-- Left: Edit Form --}}
        <div class="flex-1">
            <div class="card p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-6">Profil Bilgileri</h2>

                <form method="POST" action="{{ route('admin.users.update', $user) }}">
                    @csrf @method('PUT')

                    <div class="space-y-5">
                        <div>
                            <label class="form-label" for="name">Ad Soyad</label>
                            <input id="name" name="name" type="text" class="form-input"
                                value="{{ old('name', $user->name) }}" required>
                            @error('name') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="form-label" for="email">E-posta Adresi</label>
                            <input id="email" name="email" type="email" class="form-input"
                                value="{{ old('email', $user->email) }}" required>
                            @error('email') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        @if(auth()->user()->isAdmin())
                            <div>
                                <label class="form-label" for="role">Sistem Rolü</label>
                                <select id="role" name="role" class="form-input" required>
                                    <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>Öğrenci
                                    </option>
                                    <option value="editor" {{ old('role', $user->role) === 'editor' ? 'selected' : '' }}>Editör
                                    </option>
                                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Yönetici
                                    </option>
                                </select>
                                @error('role') <p class="form-error">{{ $message }}</p> @enderror
                                <p class="mt-1 text-xs text-gray-500">Kullanıcının sisteme erişim seviyesini belirler.</p>
                            </div>
                        @else
                            <input type="hidden" name="role" value="{{ $user->role }}">
                        @endif

                        <hr class="border-gray-200">

                        <div>
                            <h3 class="font-medium text-gray-900 mb-2">Şifre Değiştirme (İsteğe Bağlı)</h3>
                            <p class="text-xs text-gray-500 mb-4">Şifreyi değiştirmek istemiyorsanız bu alanları boş
                                bırakın.</p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="form-label" for="password">Yeni Şifre</label>
                                    <input id="password" name="password" type="password" class="form-input">
                                    @error('password') <p class="form-error">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="form-label" for="password_confirmation">Yeni Şifre (Tekrar)</label>
                                    <input id="password_confirmation" name="password_confirmation" type="password"
                                        class="form-input">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex gap-3">
                        <button type="submit" class="btn-primary">Kullanıcıyı Güncelle</button>
                        <a href="{{ route('admin.users.index') }}" class="btn-secondary">İptal</a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Right: User Info / Stats --}}
        <div class="w-full lg:w-80 space-y-6 shrink-0">

            {{-- Status Card --}}
            <div class="card p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Hesap Durumu</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-gray-500">Durum:</span>
                        @if($user->trashed())
                            <span class="text-red-600 font-medium">Silinmiş Hesaptır</span>
                        @else
                            <span class="text-green-600 font-medium">Aktif</span>
                        @endif
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-gray-500">Kayıt Tarihi:</span>
                        <span class="text-gray-900 font-medium">{{ $user->created_at->format('d.m.Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-gray-500">Son Giriş:</span>
                        <span
                            class="text-gray-900 font-medium">{{ $user->last_login_at ? $user->last_login_at->format('d.m.Y H:i') : 'Yok' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Kayıtlı Kurs Sayısı:</span>
                        <span class="text-primary-600 font-bold">{{ $user->enrollments_count }}</span>
                    </div>
                </div>

                @if(request()->routeIs('admin.users.edit'))
                    <div class="mt-6">
                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf
                            <input type="hidden" name="email" value="{{ $user->email }}">
                            <button type="submit" class="w-full btn-secondary text-xs"
                                onclick="return confirm('Kullanıcıya şifre sıfırlama e-postası gönderilecek. Onaylıyor musunuz?')">
                                Şifre Sıfırlama E-postası Gönder
                            </button>
                        </form>
                    </div>
                @endif
            </div>

        </div>

    </div>
@endsection