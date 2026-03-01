@extends('layouts.admin')

@section('title', 'Kullanıcı Ekle')
@section('page-title', 'Yeni Kullanıcı Ekle')

@section('content')
    <div class="flex flex-col lg:flex-row gap-6">

        {{-- Left: Create Form --}}
        <div class="flex-1">
            <div class="card p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-6">Profil Bilgileri</h2>

                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf

                    <div class="space-y-5">
                        <div>
                            <label class="form-label" for="name">Ad Soyad</label>
                            <input id="name" name="name" type="text" class="form-input"
                                value="{{ old('name') }}" required>
                            @error('name') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="form-label" for="email">E-posta Adresi</label>
                            <input id="email" name="email" type="email" class="form-input"
                                value="{{ old('email') }}" required>
                            @error('email') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        @if(auth()->user()->isAdmin())
                        <div>
                            <label class="form-label" for="role">Sistem Rolü</label>
                            <select id="role" name="role" class="form-input" required>
                                <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>Üye</option>
                                <option value="editor" {{ old('role') === 'editor' ? 'selected' : '' }}>Editör</option>
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Yönetici</option>
                            </select>
                            @error('role') <p class="form-error">{{ $message }}</p> @enderror
                            <p class="mt-1 text-xs text-gray-500">Kullanıcının sisteme erişim seviyesini belirler.</p>
                        </div>
                        @else
                            <input type="hidden" name="role" value="user">
                        @endif

                        <hr class="border-gray-200">

                        <div>
                            <h3 class="font-medium text-gray-900 mb-2">Güvenlik</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="form-label" for="password">Şifre</label>
                                    <input id="password" name="password" type="password" class="form-input" required>
                                    @error('password') <p class="form-error">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="form-label" for="password_confirmation">Şifre (Tekrar)</label>
                                    <input id="password_confirmation" name="password_confirmation" type="password"
                                        class="form-input" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex gap-3">
                        <button type="submit" class="btn-primary">Kullanıcıyı Kaydet</button>
                        <a href="{{ route('admin.users.index') }}" class="btn-secondary">İptal</a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Right: Information --}}
        <div class="w-full lg:w-80 space-y-6 shrink-0">
            <div class="card p-6 bg-blue-50 border-blue-100">
                <h3 class="font-semibold text-blue-800 mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                    </svg>
                    Bilgi
                </h3>
                <div class="text-sm text-blue-700 space-y-3">
                    <p>Buradan yeni bir kullanıcı veya yönetici hesabı oluşturabilirsiniz.</p>
                    <p>Oluşturduğunuz hesap bilgileri (e-posta ve şifre) ile kullanıcı doğrudan sisteme giriş yapabilir.</p>
                    <p class="font-medium mt-4">Roller:</p>
                    <ul class="list-disc pl-4 space-y-1">
                        <li><strong>Üye:</strong> Sadece kursları ve dersleri görebilir, eğitimleri tamamlayabilir.</li>
                        <li><strong>Editör:</strong> Eğitim içeriklerini düzenleyebilir, ancak sistem ayarlarına müdahale edemez.</li>
                        <li><strong>Yönetici:</strong> Sistemdeki tüm yetkilere sahiptir.</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
@endsection
