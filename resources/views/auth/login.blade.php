<x-guest-layout>
    <h2 class="text-xl font-bold text-gray-900 mb-6 text-center">Hesabınıza giriş yapın</h2>

    {{-- Session Status --}}
    @if(session('status'))
        <div class="alert-success mb-4">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label class="form-label" for="email">E-posta</label>
            <input id="email" type="email" name="email" class="form-input" value="{{ old('email') }}" required autofocus
                autocomplete="username">
            @error('email') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="form-label" for="password">Şifre</label>
            <input id="password" type="password" name="password" class="form-input" required
                autocomplete="current-password">
            @error('password') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="remember"
                    class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                Beni hatırla
            </label>
            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-primary-600 hover:underline">Şifremi
                    unuttum</a>
            @endif
        </div>

        <button type="submit" class="btn-primary w-full justify-center py-2.5">
            Giriş Yap
        </button>

        <p class="text-center text-sm text-gray-500 mt-2">
            Hesabınız yok mu?
            <a href="{{ route('register') }}" class="text-primary-600 hover:underline font-medium">Kayıt Ol</a>
        </p>
    </form>
</x-guest-layout>