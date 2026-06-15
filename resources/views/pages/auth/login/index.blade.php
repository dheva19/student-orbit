<x-layout.auth title="Masuk ke Akun">
    <x-ui.card padding="lg" :shadow="true">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h2
                style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem; letter-spacing: -0.02em;">
                Selamat Datang Kembali!
            </h2>
            <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0;">
                Silahkan masuk untuk mengakses workspace Anda.
            </p>
        </div>

        <form action="{{ route('login.post') }}" method="POST" style="display: flex; flex-direction: column; gap: 1.25rem;">
            @csrf

            {{-- Email --}}
            <div class="form-group">
                <x-ui.label for="email" required>Email</x-ui.label>
                <x-ui.input id="email" name="email" type="email" placeholder="Masukkan email..."
                    :value="old('email')" autofocus required :error="$errors->first('email')" />
            </div>

            {{-- Password --}}
            <div class="form-group">
                <x-ui.label for="password" required>Password</x-ui.label>
                <x-ui.input id="password" name="password" type="password" placeholder="Masukkan password..."
                    required :error="$errors->first('password')" />
            </div>

            {{-- Remember Me & Forgot Password --}}
            <div style="display: flex; align-items: center; justify-content: space-between; margin-top: -0.25rem;">
                <x-ui.checkbox name="remember" id="remember" label="Ingat Saya" />
                <a href="#"
                    style="font-size: 0.8125rem; font-weight: 500; color: var(--color-primary); text-decoration: none;">
                    Lupa Password?
                </a>
            </div>

            {{-- Submit Button --}}
            <x-ui.button variant="primary" size="lg" type="submit"
                style="margin-top: 0.5rem; width: 100%; justify-content: center;">
                Masuk Sekarang
            </x-ui.button>
        </form>

        {{-- Divider --}}
        <div style="display: flex; align-items: center; margin: 1.5rem 0; color: var(--text-muted);">
            <div style="flex: 1; height: 1px; background-color: var(--border-default);"></div>
            <span
                style="padding: 0 0.75rem; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Atau</span>
            <div style="flex: 1; height: 1px; background-color: var(--border-default);"></div>
        </div>

        {{-- Google Login --}}
        <x-ui.button variant="outline" size="md" style="width: 100%; justify-content: center; gap: 0.5rem;">
            <svg viewBox="-3 0 262 262" width="16" height="16" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid"
                fill="#000000">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path
                        d="M255.878 133.451c0-10.734-.871-18.567-2.756-26.69H130.55v48.448h71.947c-1.45 12.04-9.283 30.172-26.69 42.356l-.244 1.622 38.755 30.023 2.685.268c24.659-22.774 38.875-56.282 38.875-96.027"
                        fill="#4285F4"></path>
                    <path
                        d="M130.55 261.1c35.248 0 64.839-11.605 86.453-31.622l-41.196-31.913c-11.024 7.688-25.82 13.055-45.257 13.055-34.523 0-63.824-22.773-74.269-54.25l-1.531.13-40.298 31.187-.527 1.465C35.393 231.798 79.49 261.1 130.55 261.1"
                        fill="#34A853"></path>
                    <path
                        d="M56.281 156.37c-2.756-8.123-4.351-16.827-4.351-25.82 0-8.994 1.595-17.697 4.206-25.82l-.073-1.73L15.26 71.312l-1.335.635C5.077 89.644 0 109.517 0 130.55s5.077 40.905 13.925 58.602l42.356-32.782"
                        fill="#FBBC05"></path>
                    <path
                        d="M130.55 50.479c24.514 0 41.05 10.589 50.479 19.438l36.844-35.974C195.245 12.91 165.798 0 130.55 0 79.49 0 35.393 29.301 13.925 71.947l42.211 32.783c10.59-31.477 39.891-54.251 74.414-54.251"
                        fill="#EB4335"></path>
                </g>
            </svg>
            Lanjutkan dengan Google
        </x-ui.button>

        {{-- Register Link --}}
        <div style="text-align: center; margin-top: 1.5rem; font-size: 0.875rem; color: var(--text-secondary);">
            Belum punya akun?
            <a href="{{ route('register.index') }}" style="font-weight: 600; color: var(--color-primary); text-decoration: none;">Daftar di
                sini</a>
        </div>
    </x-ui.card>
</x-layout.auth>
