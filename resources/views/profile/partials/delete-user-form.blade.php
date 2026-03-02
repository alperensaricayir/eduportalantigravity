<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            Hesabı Sil
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Hesabınız silindiğinde tüm kaynakları ve verileri kalıcı olarak silinecektir. Hesabınızı silmeden önce
            lütfen saklamak istediğiniz tüm verileri veya bilgileri indirin.
        </p>
    </header>

    <button type="button"
        class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150"
        x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
        Hesabı Sil
    </button>

    <div x-show="false" class="mt-6">
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-medium text-gray-900">
                Hesabınızı silmek istediğinizden emin misiniz?
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                Hesabınız silindiğinde tüm kaynakları ve verileri kalıcı olarak silinecektir. Lütfen kalıcı olarak
                silmek istediğinizi onaylamak için şifrenizi girin.
            </p>

            <div class="mt-6">
                <label for="password" class="sr-only">Şifre</label>
                <input id="password" name="password" type="password"
                    class="mt-1 block w-3/4 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                    placeholder="Şifre" />
                @error('password', 'userDeletion')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button"
                    class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                    İptal
                </button>

                <button type="submit"
                    class="ml-3 inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Hesabı Sil
                </button>
            </div>
        </form>
    </div>
</section>