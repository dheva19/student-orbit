<x-layout.auth title="Pendaftaran Akun">
    <x-ui.card padding="lg" :shadow="true" style="max-width: 42rem; margin: 0 auto;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem; letter-spacing: -0.02em;">
                Daftar Akun Baru
            </h2>
            <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0;">
                Lengkapi informasi di bawah ini untuk membuat akun Student Orbit Anda.
            </p>
        </div>

        <form action="#" method="POST" style="display: flex; flex-direction: column; gap: 2rem;">
            @csrf

            {{-- 1. INFORMASI AKUN (User Model) --}}
            <div>
                <h3 style="font-size: 0.875rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary); margin-bottom: 1rem; border-bottom: 1px solid var(--border-default); padding-bottom: 0.5rem;">
                    Informasi Akun
                </h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem;">

                    <div class="form-group">
                        <x-ui.label for="name" required>Nama Lengkap</x-ui.label>
                        <x-ui.input id="name" name="name" value="{{ old('name') }}" :error="$errors->first('name')" placeholder="John Doe" required autofocus />
                    </div>

                    <div class="form-group">
                        <x-ui.label for="username" required>Username</x-ui.label>
                        <x-ui.input id="username" name="username" value="{{ old('username') }}" :error="$errors->first('username')" placeholder="johndoe" required />
                    </div>

                    <div class="form-group">
                        <x-ui.label for="email" required>Email</x-ui.label>
                        <x-ui.input id="email" name="email" type="email" value="{{ old('email') }}" :error="$errors->first('email')" placeholder="john@example.com" required />
                    </div>

                    <div class="form-group">
                        <x-ui.label for="contact">No. WhatsApp / Kontak</x-ui.label>
                        <x-ui.input id="contact" name="contact" value="{{ old('contact') }}" :error="$errors->first('contact')" placeholder="0812xxxx" />
                    </div>

                    <div class="form-group">
                        <x-ui.label for="password" required>Password</x-ui.label>
                        <x-ui.input id="password" name="password" type="password" :error="$errors->first('password')" placeholder="Minimal 8 karakter" required />
                    </div>

                    <div class="form-group">
                        <x-ui.label for="password_confirmation" required>Konfirmasi Password</x-ui.label>
                        <x-ui.input id="password_confirmation" name="password_confirmation" type="password" placeholder="Ulangi password" required />
                    </div>

                </div>
            </div>

            {{-- 2. DATA MAHASISWA (Student Model) --}}
            <div>
                <h3 style="font-size: 0.875rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary); margin-bottom: 1rem; border-bottom: 1px solid var(--border-default); padding-bottom: 0.5rem;">
                    Data Mahasiswa
                </h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem;">

                    <div class="form-group" style="grid-column: 1 / -1;">
                        <x-ui.label for="university_id" required>Universitas</x-ui.label>
                        <x-ui.select id="university_id" name="university_id" :error="$errors->first('university_id')" required>
                            <option value="">-- Pilih Universitas --</option>
                            <option value="1" @selected(old('university_id') == '1')>Universitas Indonesia</option>
                            <option value="2" @selected(old('university_id') == '2')>Institut Teknologi Bandung</option>
                            <option value="3" @selected(old('university_id') == '3')>Universitas Gadjah Mada</option>
                        </x-ui.select>
                    </div>

                    <div class="form-group">
                        <x-ui.label for="student_id" required>NIM / ID Mahasiswa</x-ui.label>
                        <x-ui.input id="student_id" name="student_id" value="{{ old('student_id') }}" :error="$errors->first('student_id')" placeholder="Contoh: 12345678" required />
                    </div>

                    <div class="form-group">
                        <x-ui.label for="major">Jurusan / Program Studi</x-ui.label>
                        <x-ui.input id="major" name="major" value="{{ old('major') }}" :error="$errors->first('major')" placeholder="Contoh: Teknik Informatika" />
                    </div>

                    <div class="form-group">
                        <x-ui.label for="batch_year">Tahun Angkatan</x-ui.label>
                        <x-ui.input id="batch_year" name="batch_year" type="number" min="2000" max="{{ date('Y') }}" value="{{ old('batch_year') }}" :error="$errors->first('batch_year')" placeholder="Contoh: 2023" />
                    </div>

                    <div class="form-group">
                        <x-ui.label for="date_of_birth">Tanggal Lahir</x-ui.label>
                        <x-ui.input id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth') }}" :error="$errors->first('date_of_birth')" />
                    </div>

                </div>
            </div>

            {{-- Terms & Submit --}}
            <div style="margin-top: 0.5rem;">
                <x-ui.checkbox name="terms" id="terms" required :error="$errors->first('terms')">
                    Saya menyetujui <a href="#" style="color: var(--color-primary); font-weight: 500;">Syarat dan Ketentuan</a> serta <a href="#" style="color: var(--color-primary); font-weight: 500;">Kebijakan Privasi</a>.
                </x-ui.checkbox>

                <x-ui.button variant="primary" size="lg" type="submit" style="margin-top: 1.5rem; width: 100%; justify-content: center;">
                    Daftar Sekarang
                </x-ui.button>
            </div>
        </form>

        {{-- Divider --}}
        <div style="display: flex; align-items: center; margin: 1.5rem 0; color: var(--text-muted);">
            <div style="flex: 1; height: 1px; background-color: var(--border-default);"></div>
            <span style="padding: 0 0.75rem; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Atau</span>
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
            Daftar dengan Google
        </x-ui.button>

        {{-- Login Link --}}
        <div style="text-align: center; margin-top: 1.5rem; font-size: 0.875rem; color: var(--text-secondary);">
            Sudah punya akun?
            <a href="/login" style="font-weight: 600; color: var(--color-primary); text-decoration: none;">Masuk di sini</a>
        </div>
    </x-ui.card>
</x-layout.auth>
