```blade
<x-layouts::auth :title="__('Masuk ke TukarJam')">
    <div class="flex flex-col gap-6">

        <div class="text-center">
            <h2 class="text-2xl font-bold text-[#315b45]">
                Selamat Datang!
            </h2>
            <p class="mt-2 text-sm text-gray-500">
                Masuk ke akun TukarJam kamu
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status
            class="text-center"
            :status="session('status')"
        />

        @if ($teamInvitation)
            <x-team-invitation-alert
                :invitation="$teamInvitation"
                :action="__('Masuk')"
            />
        @endif

        <x-passkey-verify />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5">
            @csrf

            <!-- Email -->
            <flux:input
                name="email"
                :label="__('Alamat Email')"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="nama@email.com"
            />

            <!-- Password -->
            <div class="relative">
                <flux:input
                    name="password"
                    :label="__('Kata Sandi')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Masukkan kata sandi')"
                    viewable
                />

                @if (Route::has('password.request'))
                    <flux:link
                        class="absolute top-0 text-sm end-0"
                        :href="route('password.request')"
                        wire:navigate
                    >
                        Lupa kata sandi?
                    </flux:link>
                @endif
            </div>

            <!-- Remember Me -->
            <flux:checkbox
                name="remember"
                :label="__('Ingat saya')"
                :checked="old('remember')"
            />

            <!-- Login Button -->
            <flux:button
                variant="primary"
                type="submit"
                class="w-full"
                data-test="login-button"
            >
                Masuk ke TukarJam
            </flux:button>
        </form>

        <!-- Register -->
        <div class="text-sm text-center text-gray-600">
            Belum punya akun?

            <flux:link
                :href="$teamInvitation ? route('register', ['invitation' => $teamInvitation['code']]) : route('register')"
                data-test="register-link"
                wire:navigate
            >
                Daftar sekarang
            </flux:link>
        </div>

    </div>
</x-layouts::auth>
```