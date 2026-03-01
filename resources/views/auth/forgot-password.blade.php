<x-guest-layout>
    <h2 class="text-xl font-bold text-gray-900 mb-2 text-center">Şifremi Unuttum</h2>
    <p class="text-sm text-gray-500 text-center mb-6">
        E-posta adresinizi girin, şifre sıfırlama bağlantısını göndereceğiz.
    </p>

    @if(session('status'))
        <div class="alert-success mb-4">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label class="form-label" for="email">E-posta</label>
            <input id="email" type="email" name="email" class="form-input" value="{{ old('email') }}" required
                autofocus>
            @error('email') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-primary w-full justify-center py-2.5">
            Sıfırlama Bağlantısı Gönder
        </button>

        <p class="text-center text-sm mt-2">
            <a href="{{ route('login') }}" class="text-primary-600 hover:underline">← Giriş sayfasına dön</a>
        </p>
    </form>
</x-guest-layout>