<x-layout.main title="UI Components">

    {{-- Breadcrumb --}}
    <x-ui.breadcrumb style="margin-bottom: 1.25rem;">
        <x-ui.breadcrumb-item href="/">Beranda</x-ui.breadcrumb-item>
        <x-ui.breadcrumb-item :active="true">UI Components</x-ui.breadcrumb-item>
    </x-ui.breadcrumb>

    {{-- Page Header --}}
    <div style="display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem;">
        <div>
            <div style="display: flex; align-items: center; gap: 0.625rem; margin-bottom: 0.4rem;">
                <h2 style="font-size: 1.375rem; font-weight: 700; color: var(--text-primary); margin: 0; letter-spacing: -0.02em;">
                    UI Component Showcase
                </h2>
                <x-ui.badge variant="primary" dot>v1.0</x-ui.badge>
            </div>
            <p style="color: var(--text-secondary); font-size: 0.875rem; margin: 0;">
                Design system dasar untuk Student Orbit — light &amp; dark mode ready.
            </p>
        </div>

        {{-- Dropdown demo di header --}}
        <x-ui.dropdown id="header-dropdown" align="right">
            <x-slot:trigger>
                <x-ui.button variant="secondary" size="sm">
                    Aksi
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </x-ui.button>
            </x-slot:trigger>
            <div class="dropdown-label">Pilihan</div>
            <button class="dropdown-item">
                <svg class="dropdown-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                Edit
            </button>
            <button class="dropdown-item">
                <svg class="dropdown-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                Duplikat
            </button>
            <div class="dropdown-divider"></div>
            <button class="dropdown-item danger">
                <svg class="dropdown-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                Hapus
            </button>
        </x-ui.dropdown>
    </div>

    {{-- Grid Layout --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 1.25rem;">

        {{-- BUTTONS --}}
        <x-ui.card>
            <h3 style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin:0 0 1rem;">Button</h3>
            <div style="display:flex;flex-direction:column;gap:0.75rem;">
                <div>
                    <p style="font-size:0.75rem;color:var(--text-muted);margin-bottom:0.4rem;">Variants</p>
                    <div style="display:flex;flex-wrap:wrap;gap:0.4rem;align-items:center;">
                        <x-ui.button variant="primary">Primary</x-ui.button>
                        <x-ui.button variant="secondary">Secondary</x-ui.button>
                        <x-ui.button variant="outline">Outline</x-ui.button>
                        <x-ui.button variant="ghost">Ghost</x-ui.button>
                        <x-ui.button variant="danger">Danger</x-ui.button>
                    </div>
                </div>
                <div>
                    <p style="font-size:0.75rem;color:var(--text-muted);margin-bottom:0.4rem;">Sizes + Spinner</p>
                    <div style="display:flex;flex-wrap:wrap;gap:0.4rem;align-items:center;">
                        <x-ui.button variant="primary" size="sm">
                            <x-ui.spinner size="sm" color="white"/>Saving...
                        </x-ui.button>
                        <x-ui.button variant="primary" size="md">Medium</x-ui.button>
                        <x-ui.button variant="primary" size="lg">Large</x-ui.button>
                        <x-ui.button variant="secondary" :disabled="true">Disabled</x-ui.button>
                    </div>
                </div>
            </div>
        </x-ui.card>

        {{-- BADGES --}}
        <x-ui.card>
            <h3 style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin:0 0 1rem;">Badge</h3>
            <div style="display:flex;flex-direction:column;gap:0.75rem;">
                <div style="display:flex;flex-wrap:wrap;gap:0.4rem;">
                    <x-ui.badge variant="primary">Primary</x-ui.badge>
                    <x-ui.badge variant="success">Success</x-ui.badge>
                    <x-ui.badge variant="warning">Warning</x-ui.badge>
                    <x-ui.badge variant="danger">Danger</x-ui.badge>
                    <x-ui.badge variant="info">Info</x-ui.badge>
                    <x-ui.badge variant="ghost">Ghost</x-ui.badge>
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:0.4rem;">
                    <x-ui.badge variant="success" dot>Aktif</x-ui.badge>
                    <x-ui.badge variant="warning" dot>Pending</x-ui.badge>
                    <x-ui.badge variant="danger" dot>Tidak Hadir</x-ui.badge>
                </div>
            </div>
        </x-ui.card>

        {{-- INPUT & LABEL --}}
        <x-ui.card>
            <h3 style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin:0 0 1rem;">Input & Label</h3>
            <div style="display:flex;flex-direction:column;gap:0.75rem;">
                <div class="form-group">
                    <x-ui.label for="demo_name" required>Nama Lengkap</x-ui.label>
                    <x-ui.input id="demo_name" name="nama" placeholder="Masukkan nama..." />
                </div>
                <div class="form-group">
                    <x-ui.label for="demo_password">Password</x-ui.label>
                    <x-ui.input id="demo_password" name="password" type="password" placeholder="Masukkan password..." />
                </div>
                <div class="form-group">
                    <x-ui.label for="demo_error" required>NISN</x-ui.label>
                    <x-ui.input id="demo_error" name="nisn" value="123" error="NISN harus 10 digit angka." />
                </div>
            </div>
        </x-ui.card>

        {{-- SELECT & TEXTAREA --}}
        <x-ui.card>
            <h3 style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin:0 0 1rem;">Select & Textarea</h3>
            <div style="display:flex;flex-direction:column;gap:0.75rem;">
                <div class="form-group">
                    <x-ui.label for="demo_kelas" required>Kelas</x-ui.label>
                    <x-ui.select id="demo_kelas" name="kelas" placeholder="Pilih kelas...">
                        <option value="10a">X — IPA A</option>
                        <option value="11a">XI — IPA A</option>
                        <option value="12a">XII — IPA A</option>
                    </x-ui.select>
                </div>
                <div class="form-group">
                    <x-ui.label for="demo_catatan">Catatan</x-ui.label>
                    <x-ui.textarea id="demo_catatan" name="catatan" placeholder="Tulis catatan..." rows="3" />
                </div>
            </div>
        </x-ui.card>

        {{-- CHECKBOX & RADIO --}}
        <x-ui.card>
            <h3 style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin:0 0 1rem;">Checkbox & Radio</h3>
            <div style="display:flex;flex-direction:column;gap:0.875rem;">
                <div>
                    <p style="font-size:0.75rem;color:var(--text-muted);margin-bottom:0.5rem;">Checkbox</p>
                    <div style="display:flex;flex-direction:column;gap:0.5rem;">
                        <x-ui.checkbox name="hadir" value="1" label="Hadir" description="Siswa hadir hari ini" :checked="true" />
                        <x-ui.checkbox name="izin" value="1" label="Izin" />
                        <x-ui.checkbox name="sakit" value="1" label="Sakit" :disabled="true" />
                    </div>
                </div>
                <div>
                    <p style="font-size:0.75rem;color:var(--text-muted);margin-bottom:0.5rem;">Radio</p>
                    <div style="display:flex;flex-direction:column;gap:0.5rem;">
                        <x-ui.radio name="gender" value="L" label="Laki-laki" :checked="true" />
                        <x-ui.radio name="gender" value="P" label="Perempuan" />
                        <x-ui.radio name="gender" value="X" label="Tidak Diisi" :disabled="true" />
                    </div>
                </div>
            </div>
        </x-ui.card>

        {{-- TOGGLE & SPINNER --}}
        <x-ui.card>
            <h3 style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin:0 0 1rem;">Toggle & Spinner</h3>
            <div style="display:flex;flex-direction:column;gap:0.875rem;">
                <div>
                    <p style="font-size:0.75rem;color:var(--text-muted);margin-bottom:0.5rem;">Toggle Sizes</p>
                    <div style="display:flex;flex-direction:column;gap:0.5rem;">
                        <x-ui.toggle size="sm" label="Small toggle" />
                        <x-ui.toggle size="md" label="Medium toggle" :checked="true" />
                        <x-ui.toggle size="lg" label="Large toggle" />
                        <x-ui.toggle size="md" label="Disabled toggle" :disabled="true" :checked="true" />
                    </div>
                </div>
                <div>
                    <p style="font-size:0.75rem;color:var(--text-muted);margin-bottom:0.5rem;">Spinner</p>
                    <div style="display:flex;align-items:center;gap:1rem;">
                        <x-ui.spinner size="sm" color="primary" />
                        <x-ui.spinner size="md" color="primary" />
                        <x-ui.spinner size="lg" color="primary" />
                        <x-ui.spinner size="xl" color="primary" />
                    </div>
                </div>
            </div>
        </x-ui.card>

        {{-- ALERTS --}}
        <x-ui.card style="grid-column: 1 / -1;">
            <h3 style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin:0 0 1rem;">Alert</h3>
            <div style="display:flex;flex-direction:column;gap:0.625rem;">
                <x-ui.alert variant="success" title="Data Berhasil Disimpan" dismissible>Informasi siswa telah berhasil diperbarui.</x-ui.alert>
                <x-ui.alert variant="info" title="Sinkronisasi Otomatis" dismissible>Data akan disinkronkan setiap pukul 00.00 WIB.</x-ui.alert>
                <x-ui.alert variant="warning" title="Peringatan Kehadiran" dismissible>3 siswa memiliki kehadiran di bawah 75%.</x-ui.alert>
                <x-ui.alert variant="danger" title="Gagal Menyimpan" dismissible>Terjadi kesalahan saat menyimpan data.</x-ui.alert>
            </div>
        </x-ui.card>

        {{-- TOAST --}}
        <x-ui.card>
            <h3 style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin:0 0 1rem;">Toast</h3>
            <div style="display:flex;flex-wrap:wrap;gap:0.4rem;">
                <x-ui.button variant="outline" size="sm" onclick="Toast.success('Data berhasil disimpan!', {title:'Sukses'})">Success</x-ui.button>
                <x-ui.button variant="outline" size="sm" onclick="Toast.info('Fitur ini masih dalam pengembangan.', {title:'Info'})">Info</x-ui.button>
                <x-ui.button variant="outline" size="sm" onclick="Toast.warning('Sisa kuota hampir habis.', {title:'Peringatan'})">Warning</x-ui.button>
                <x-ui.button variant="outline" size="sm" onclick="Toast.danger('Gagal menghubungi server.', {title:'Error'})">Danger</x-ui.button>
            </div>
            <p style="font-size:0.75rem;color:var(--text-muted);margin-top:0.75rem;">Klik tombol untuk melihat toast notification di pojok kanan atas.</p>
        </x-ui.card>

        {{-- MODAL --}}
        <x-ui.card>
            <h3 style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin:0 0 1rem;">Modal</h3>
            <div style="display:flex;flex-wrap:wrap;gap:0.4rem;">
                <x-ui.button variant="primary" size="sm" onclick="Modal.open('demo-modal-sm')">Small</x-ui.button>
                <x-ui.button variant="secondary" size="sm" onclick="Modal.open('demo-modal-md')">Medium</x-ui.button>
                <x-ui.button variant="outline" size="sm" onclick="Modal.open('demo-modal-confirm')">Konfirmasi</x-ui.button>
            </div>
        </x-ui.card>

        {{-- DROPDOWN --}}
        <x-ui.card>
            <h3 style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin:0 0 1rem;">Dropdown</h3>
            <div style="display:flex;gap:0.75rem;align-items:flex-start;">
                <x-ui.dropdown id="demo-dd-1" align="left">
                    <x-slot:trigger>
                        <x-ui.button variant="secondary" size="md">
                            Menu
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </x-ui.button>
                    </x-slot:trigger>
                    <div class="dropdown-label">Akun</div>
                    <a href="#" class="dropdown-item">Profil Saya</a>
                    <a href="#" class="dropdown-item">Pengaturan</a>
                    <div class="dropdown-divider"></div>
                    <button class="dropdown-item danger">Keluar</button>
                </x-ui.dropdown>

                <x-ui.dropdown id="demo-dd-2" align="left">
                    <x-slot:trigger>
                        <x-ui.button variant="outline" size="md">
                            Filter
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </x-ui.button>
                    </x-slot:trigger>
                    <button class="dropdown-item">Semua Kelas</button>
                    <button class="dropdown-item">Kelas X</button>
                    <button class="dropdown-item">Kelas XI</button>
                    <button class="dropdown-item">Kelas XII</button>
                </x-ui.dropdown>
            </div>
        </x-ui.card>

        {{-- CARD VARIANTS --}}
        <x-ui.card style="grid-column: 1 / -1;">
            <h3 style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin:0 0 1rem;">Card Variants</h3>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:0.75rem;">
                <x-ui.card padding="sm">
                    <p style="font-size:0.875rem;font-weight:600;color:var(--text-primary);">Small Padding</p>
                    <p style="font-size:0.75rem;color:var(--text-muted);">padding: 1rem</p>
                </x-ui.card>
                <x-ui.card padding="md">
                    <p style="font-size:0.875rem;font-weight:600;color:var(--text-primary);">Medium (default)</p>
                    <p style="font-size:0.75rem;color:var(--text-muted);">padding: 1.5rem</p>
                </x-ui.card>
                <x-ui.card padding="lg" :shadow="true">
                    <p style="font-size:0.875rem;font-weight:600;color:var(--text-primary);">Large + Shadow</p>
                    <p style="font-size:0.75rem;color:var(--text-muted);">padding: 2rem</p>
                </x-ui.card>
                <x-ui.card :hover="true">
                    <p style="font-size:0.875rem;font-weight:600;color:var(--text-primary);">Hover Effect</p>
                    <p style="font-size:0.75rem;color:var(--text-muted);">Hover untuk animasi</p>
                </x-ui.card>
            </div>
        </x-ui.card>

        {{-- TABLE --}}
        <x-ui.card padding="none" style="grid-column: 1 / -1;">
            <div style="padding: 1rem 1.25rem 0.875rem; border-bottom: 1px solid var(--border-default); display:flex; align-items:center; justify-content:space-between;">
                <h3 style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin:0;">Table</h3>
                <x-ui.badge variant="info">Responsive</x-ui.badge>
            </div>
            <x-ui.table :striped="true">
                <thead>
                    <tr>
                        <th>Nama Siswa</th>
                        <th>NISN</th>
                        <th>Kelas</th>
                        <th>Status</th>
                        <th>Nilai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['Ahmad Fauzi', '0012345678', 'X IPA A', 'success', 'Aktif', 92],
                        ['Budi Santoso', '0012345679', 'X IPA B', 'warning', 'Izin', 85],
                        ['Citra Dewi', '0012345680', 'XI IPA A', 'success', 'Aktif', 97],
                        ['Dani Pratama', '0012345681', 'XI IPS A', 'danger', 'Alpa', 73],
                        ['Eka Rahayu', '0012345682', 'XII IPA A', 'success', 'Aktif', 89],
                    ] as $siswa)
                    <tr>
                        <td>{{ $siswa[0] }}</td>
                        <td style="font-family:monospace;font-size:0.8125rem;">{{ $siswa[1] }}</td>
                        <td>{{ $siswa[2] }}</td>
                        <td><x-ui.badge :variant="$siswa[3]" dot>{{ $siswa[4] }}</x-ui.badge></td>
                        <td style="font-weight:600;color:var(--text-primary);">{{ $siswa[5] }}</td>
                        <td>
                            <div style="display:flex;gap:0.375rem;">
                                <x-ui.button variant="ghost" size="sm">Edit</x-ui.button>
                                <x-ui.button variant="ghost" size="sm" style="color:var(--color-danger-text);">Hapus</x-ui.button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>

    </div>

    {{-- Modal: Small --}}
    <x-ui.modal id="demo-modal-sm" title="Modal Kecil" size="sm">
        <p>Ini adalah contoh modal dengan ukuran <strong>small</strong>. Cocok untuk pesan singkat atau konfirmasi sederhana.</p>
        <x-slot:footer>
            <x-ui.button variant="ghost" size="sm" onclick="Modal.close('demo-modal-sm')">Batal</x-ui.button>
            <x-ui.button variant="primary" size="sm" onclick="Modal.close('demo-modal-sm')">Konfirmasi</x-ui.button>
        </x-slot:footer>
    </x-ui.modal>

    {{-- Modal: Medium --}}
    <x-ui.modal id="demo-modal-md" title="Tambah Data Siswa" size="md">
        <div style="display:flex;flex-direction:column;gap:0.875rem;">
            <div class="form-group">
                <x-ui.label for="modal_nama" required>Nama Lengkap</x-ui.label>
                <x-ui.input id="modal_nama" name="nama" placeholder="Masukkan nama lengkap..." />
            </div>
            <div class="form-group">
                <x-ui.label for="modal_kelas" required>Kelas</x-ui.label>
                <x-ui.select id="modal_kelas" name="kelas" placeholder="Pilih kelas...">
                    <option>X IPA A</option>
                    <option>XI IPA A</option>
                </x-ui.select>
            </div>
            <div class="form-group">
                <x-ui.label for="modal_catatan">Catatan</x-ui.label>
                <x-ui.textarea id="modal_catatan" name="catatan" placeholder="Opsional..." rows="2" />
            </div>
        </div>
        <x-slot:footer>
            <x-ui.button variant="ghost" size="sm" onclick="Modal.close('demo-modal-md')">Batal</x-ui.button>
            <x-ui.button variant="primary" size="sm">Simpan Data</x-ui.button>
        </x-slot:footer>
    </x-ui.modal>

    {{-- Modal: Confirm --}}
    <x-ui.modal id="demo-modal-confirm" title="Hapus Data" size="sm">
        <div style="display:flex;flex-direction:column;gap:0.625rem;">
            <p style="color:var(--text-secondary);">Apakah kamu yakin ingin menghapus data siswa <strong style="color:var(--text-primary);">Ahmad Fauzi</strong>? Tindakan ini tidak dapat dibatalkan.</p>
        </div>
        <x-slot:footer>
            <x-ui.button variant="ghost" size="sm" onclick="Modal.close('demo-modal-confirm')">Batal</x-ui.button>
            <x-ui.button variant="danger" size="sm" onclick="Modal.close('demo-modal-confirm'); Toast.danger('Data berhasil dihapus', {title:'Terhapus'})">Ya, Hapus</x-ui.button>
        </x-slot:footer>
    </x-ui.modal>

</x-layout.main>
