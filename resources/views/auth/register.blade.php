<x-guest-layout>
    <h2 class="text-xl font-bold text-gray-900 mb-6 text-center">Yeni hesap oluştur</h2>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label class="form-label" for="name">Ad Soyad</label>
            <input id="name" type="text" name="name" class="form-input" value="{{ old('name') }}" required autofocus
                autocomplete="name">
            @error('name') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="form-label" for="email">E-posta</label>
            <input id="email" type="email" name="email" class="form-input" value="{{ old('email') }}" required
                autocomplete="username">
            @error('email') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="form-label" for="password">Şifre</label>
            <input id="password" type="password" name="password" class="form-input" required
                autocomplete="new-password">
            @error('password') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="form-label" for="password_confirmation">Şifre Tekrar</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-input" required
                autocomplete="new-password">
            @error('password_confirmation') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-primary w-full justify-center py-2.5">
            Kayıt Ol
        </button>

        <p class="text-center text-sm text-gray-500">
            Zaten hesabınız var mı?
            <a href="{{ route('login') }}" class="text-primary-600 hover:underline font-medium">Giriş Yap</a>
        </p>
    </form>
</x-guest-layout>