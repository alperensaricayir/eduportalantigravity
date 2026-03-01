<x-guest-layout>
    <h2 class="text-xl font-bold text-gray-900 mb-6 text-center">Yeni Şifre Belirle</h2>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label class="form-label" for="email">E-posta</label>
            <input id="email" type="email" name="email" class="form-input" value="{{ old('email', $request->email) }}"
                required autofocus autocomplete="username">
            @error('email') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="form-label" for="password">Yeni Şifre</label>
            <input id="password" type="password" name="password" class="form-input" required
                autocomplete="new-password">
            @error('password') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="form-label" for="password_confirmation">Şifre Tekrar</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-input" required
                autocomplete="new-password">
        </div>

        <button type="submit" class="btn-primary w-full justify-center py-2.5">
            Şifremi Sıfırla
        </button>
    </form>
</x-guest-layout>