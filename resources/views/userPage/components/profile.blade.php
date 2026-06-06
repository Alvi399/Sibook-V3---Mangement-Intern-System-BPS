@extends('userPage.layouts.main')
@section('content')
    <div class="content-area px-4 py-4">
        <div class="bg-white rounded-3xl shadow-lg p-4 sm:p-8 mt-12 mb-12">
            <div class="p-6 sm:p-8">
                <div class="flex items-center justify-between mb-6">
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">
                        Profil Saya
                    </h1>
                </div>
                <form id="profileForm" action="/profile/update" class="space-y-6" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="name"
                                class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                                value="{{ auth()->user()->name }}" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                            <input type="text"
                                class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                                value="{{ auth()->user()->username }}" disabled />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="email"
                                class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                                value="{{ auth()->user()->email }}" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Whatsapp</label>
                            <input type="number" name="no_whatsapp"
                                class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                                value="{{ auth()->user()->no_whatsapp }}" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir"
                                class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                                value="{{ auth()->user()->tanggal_lahir }}" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Asal Universitas</label>
                            <select id="asal_universitas" name="asal_universitas"
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm"
                                required>
                                <option value="" disabled selected>-- Pilih asal universitas --</option>

                                {{-- Universitas di Jawa Barat --}}
                                <optgroup label="Jawa Barat">
                                    <option value="Institut Teknologi Bandung"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Institut Teknologi Bandung' ? 'selected' : '' }}>
                                        Institut Teknologi Bandung</option>
                                    <option value="Universitas Padjadjaran"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Padjadjaran' ? 'selected' : '' }}>
                                        Universitas Padjadjaran</option>
                                    <option value="Universitas Pendidikan Indonesia"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Pendidikan Indonesia' ? 'selected' : '' }}>
                                        Universitas Pendidikan Indonesia</option>
                                    <option value="Universitas Islam Bandung"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Islam Bandung' ? 'selected' : '' }}>
                                        Universitas Islam Bandung</option>
                                    <option value="Universitas Telkom"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Telkom' ? 'selected' : '' }}>
                                        Universitas Telkom</option>
                                    <option value="Universitas Gunadarma"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Gunadarma' ? 'selected' : '' }}>
                                        Universitas Gunadarma</option>
                                </optgroup>

                                {{-- Universitas di DKI Jakarta --}}
                                <optgroup label="DKI Jakarta">
                                    <option value="Universitas Indonesia"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Indonesia' ? 'selected' : '' }}>
                                        Universitas Indonesia</option>
                                    <option value="Universitas Negeri Jakarta"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Negeri Jakarta' ? 'selected' : '' }}>
                                        Universitas Negeri Jakarta</option>
                                    <option value="Universitas Trisakti"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Trisakti' ? 'selected' : '' }}>
                                        Universitas Trisakti</option>
                                    <option value="Universitas Tarumanagara"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Tarumanagara' ? 'selected' : '' }}>
                                        Universitas Tarumanagara</option>
                                    <option value="Universitas Bina Nusantara"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Bina Nusantara' ? 'selected' : '' }}>
                                        Universitas Bina Nusantara</option>
                                    <option value="Universitas Esa Unggul"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Esa Unggul' ? 'selected' : '' }}>
                                        Universitas Esa Unggul</option>
                                </optgroup>

                                {{-- Universitas di Jawa Tengah --}}
                                <optgroup label="Jawa Tengah">
                                    <option value="Universitas Diponegoro"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Diponegoro' ? 'selected' : '' }}>
                                        Universitas Diponegoro</option>
                                    <option value="Universitas Negeri Semarang"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Negeri Semarang' ? 'selected' : '' }}>
                                        Universitas Negeri Semarang</option>
                                    <option value="Universitas Jenderal Soedirman"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Jenderal Soedirman' ? 'selected' : '' }}>
                                        Universitas Jenderal Soedirman</option>
                                    <option value="Universitas Islam Sultan Agung"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Islam Sultan Agung' ? 'selected' : '' }}>
                                        Universitas Islam Sultan Agung</option>
                                    <option value="Universitas Muhammadiyah Surakarta"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Muhammadiyah Surakarta' ? 'selected' : '' }}>
                                        Universitas Muhammadiyah Surakarta</option>
                                </optgroup>

                                {{-- Universitas di DI Yogyakarta --}}
                                <optgroup label="Yogyakarta">
                                    <option value="Universitas Gadjah Mada"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Gadjah Mada' ? 'selected' : '' }}>
                                        Universitas Gadjah Mada</option>
                                    <option value="Universitas Negeri Yogyakarta"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Negeri Yogyakarta' ? 'selected' : '' }}>
                                        Universitas Negeri Yogyakarta</option>
                                    <option value="Universitas Islam Indonesia"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Islam Indonesia' ? 'selected' : '' }}>
                                        Universitas Islam Indonesia</option>
                                    <option value="Universitas Ahmad Dahlan"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Ahmad Dahlan' ? 'selected' : '' }}>
                                        Universitas Ahmad Dahlan</option>
                                    <option value="Universitas Atma Jaya Yogyakarta"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Atma Jaya Yogyakarta' ? 'selected' : '' }}>
                                        Universitas Atma Jaya Yogyakarta</option>
                                </optgroup>

                                {{-- Universitas di Jawa Timur --}}
                                <optgroup label="Jawa Timur">
                                    <option value="Universitas Airlangga"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Airlangga' ? 'selected' : '' }}>
                                        Universitas Airlangga</option>
                                    <option value="Institut Teknologi Sepuluh Nopember"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Institut Teknologi Sepuluh Nopember' ? 'selected' : '' }}>
                                        Institut Teknologi Sepuluh Nopember</option>
                                    <option value="Universitas Brawijaya"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Brawijaya' ? 'selected' : '' }}>
                                        Universitas Brawijaya</option>
                                    <option value="Universitas Negeri Malang"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Negeri Malang' ? 'selected' : '' }}>
                                        Universitas Negeri Malang</option>
                                    <option value="Universitas Islam Negeri Sunan Ampel"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Islam Negeri Sunan Ampel' ? 'selected' : '' }}>
                                        Universitas Islam Negeri Sunan Ampel</option>
                                    <option value="Universitas Muhammadiyah Malang"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Muhammadiyah Malang' ? 'selected' : '' }}>
                                        Universitas Muhammadiyah Malang</option>
                                    <option value="Universitas Negeri Surabaya"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Negeri Surabaya' ? 'selected' : '' }}>
                                        Universitas Negeri Surabaya</option>
                                    <option value="Universitas Trunojoyo Madura"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Trunojoyo Madura' ? 'selected' : '' }}>
                                        Universitas Trunojoyo Madura</option>
                                    <option value="Universitas Bhayangkara Surabaya"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Bhayangkara Surabaya' ? 'selected' : '' }}>
                                        Universitas Bhayangkara Surabaya</option>
                                    <option value="Universitas Surabaya"
                                        {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Universitas Surabaya' ? 'selected' : '' }}>
                                        Universitas Surabaya</option>
                                </optgroup>
                                <option value="Lainnya" id="custom-universitas-option"
                                    {{ old('asal_universitas', auth()->user()->asal_universitas) == 'Lainnya' ? 'selected' : '' }}>
                                    Lainnya</option>
                                @if (auth()->user()->asal_universitas &&
                                        !collect([
                                            'Institut Teknologi Bandung',
                                            'Universitas Padjadjaran',
                                            'Universitas Pendidikan Indonesia',
                                            'Universitas Islam Bandung',
                                            'Universitas Telkom',
                                            'Universitas Gunadarma',
                                            'Universitas Indonesia',
                                            'Universitas Negeri Jakarta',
                                            'Universitas Trisakti',
                                            'Universitas Tarumanagara',
                                            'Universitas Bina Nusantara',
                                            'Universitas Esa Unggul',
                                            'Universitas Diponegoro',
                                            'Universitas Negeri Semarang',
                                            'Universitas Jenderal Soedirman',
                                            'Universitas Islam Sultan Agung',
                                            'Universitas Muhammadiyah Surakarta',
                                            'Universitas Gadjah Mada',
                                            'Universitas Negeri Yogyakarta',
                                            'Universitas Islam Indonesia',
                                            'Universitas Ahmad Dahlan',
                                            'Universitas Atma Jaya Yogyakarta',
                                            'Universitas Airlangga',
                                            'Institut Teknologi Sepuluh Nopember',
                                            'Universitas Brawijaya',
                                            'Universitas Negeri Malang',
                                            'Universitas Islam Negeri Sunan Ampel',
                                            'Universitas Muhammadiyah Malang',
                                            'Universitas Negeri Surabaya',
                                            'Universitas Trunojoyo Madura',
                                            'Universitas Bhayangkara Surabaya',
                                            'Universitas Surabaya',
                                            'Lainnya',
                                        ])->contains(auth()->user()->asal_universitas))
                                    <option value="{{ auth()->user()->asal_universitas }}" selected>
                                        {{ auth()->user()->asal_universitas }}</option>
                                @endif
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Team / Divisi</label>
                            <select id="tim_divisi" name="tim_divisi"
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm"
                                required>
                                <option value="" disabled selected>-- Pilih Team / Divisi --</option>
                                <option value="Umum"
                                    {{ old('tim_divisi', auth()->user()->tim_divisi) == 'Umum' ? 'selected' : '' }}>
                                    Umum</option>
                                <option value="Humas, dan Pojok Statistik, SDI"
                                    {{ old('tim_divisi', auth()->user()->tim_divisi) == 'Humas, dan Pojok Statistik, SDI' ? 'selected' : '' }}>
                                    Humas, dan Pojok Statistik, SDI</option>
                                <option value="Diseminasi, Pengolahan Data, Jaringan"
                                    {{ old('tim_divisi', auth()->user()->tim_divisi) == 'Diseminasi, Pengolahan Data, Jaringan' ? 'selected' : '' }}>
                                    Diseminasi, Pengolahan Data, Jaringan</option>
                                <option value="Susenas dan Sakerduk, Ketahanan Sosial dan Desa Cantik"
                                    {{ old('tim_divisi', auth()->user()->tim_divisi) == 'Susenas dan Sakerduk, Ketahanan Sosial dan Desa Cantik' ? 'selected' : '' }}>
                                    Susenas dan Sakerduk, Ketahanan Sosial dan Desa Cantik</option>
                                <option value="Pertanian, Industri dan PEK"
                                    {{ old('tim_divisi', auth()->user()->tim_divisi) == 'Pertanian, Industri dan PEK' ? 'selected' : '' }}>
                                    Pertanian, Industri dan PEK</option>
                                <option value="Distribusi Jasa"
                                    {{ old('tim_divisi', auth()->user()->tim_divisi) == 'Distribusi Jasa' ? 'selected' : '' }}>
                                    Distribusi Jasa</option>
                                <option value="Harga"
                                    {{ old('tim_divisi', auth()->user()->tim_divisi) == 'Harga' ? 'selected' : '' }}>
                                    Harga</option>
                                <option value="Neraca Produksi dan Konsumsi, Analisis"
                                    {{ old('tim_divisi', auth()->user()->tim_divisi) == 'Neraca Produksi dan Konsumsi, Analisis' ? 'selected' : '' }}>
                                    Neraca Produksi dan Konsumsi, Analisis</option>
                                <option value="SAKIP, ZI, IPS"
                                    {{ old('tim_divisi', auth()->user()->tim_divisi) == 'SAKIP, ZI, IPS' ? 'selected' : '' }}>
                                    SAKIP, ZI, IPS</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                            <div class="flex items-center space-x-6">
                                <div class="flex items-center">
                                    <input type="radio" name="jenis_kelamin" value="Laki-laki"
                                        class="form-radio h-4 w-4 text-primary focus:ring-primary border-gray-300"
                                        {{ old('jenis_kelamin', auth()->user()->jenis_kelamin) == 'Laki-laki' ? 'checked' : '' }}
                                        required />
                                    <label class="ml-2 text-sm text-gray-700 me-4">Laki-laki</label>
                                    <input type="radio" name="jenis_kelamin" value="Perempuan"
                                        class="form-radio h-4 w-4 text-primary focus:ring-primary border-gray-300"
                                        {{ old('jenis_kelamin', auth()->user()->jenis_kelamin) == 'Perempuan' ? 'checked' : '' }}
                                        required />
                                    <label class="ml-2 text-sm text-gray-700">Perempuan</label>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Masuk</label>
                            <input type="date" name="tanggal_masuk"
                                class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                                value="{{ auth()->user()->tanggal_masuk }}" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Keluar</label>
                            <input type="date" name="tanggal_keluar"
                                class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                                value="{{ auth()->user()->tanggal_keluar }}" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Total Hari Kerja Aktif</label>
                            <input type="text"
                                class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                                value="{{ auth()->user()->total_hari_kerja }} Hari" disabled />
                        </div>

                    </div>
                    <div class="flex items-center justify-end space-x-4 pt-6">
                        <button type="submit" id="saveBtn"
                            class="px-6 py-2 bg-primary text-white rounded-button hover:bg-primary/90 transition-colors whitespace-nowrap">
                            <i class="ri-save-line mr-2"></i>
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const asalUniversitasSelect = document.getElementById("asal_universitas");
            let customUniversitas = null;

            if (asalUniversitasSelect) {
                asalUniversitasSelect.addEventListener("change", function() {
                    if (this.value === "Lainnya") {
                        Swal.fire({
                            title: 'Masukkan nama universitas',
                            input: 'text',
                            inputPlaceholder: 'Nama universitas Anda',
                            showCancelButton: true,
                            confirmButtonText: 'Simpan',
                            cancelButtonText: 'Batal',
                            preConfirm: (value) => {
                                if (!value) {
                                    Swal.showValidationMessage(
                                        'Nama universitas tidak boleh kosong');
                                }
                                return value;
                            }
                        }).then((result) => {
                            if (result.isConfirmed && result.value) {
                                customUniversitas = result.value;
                                // Optionally show the value in the select
                                this.options[this.selectedIndex].text = result.value;
                            } else {
                                customUniversitas = null;
                                this.selectedIndex = 0; // Reset selection if cancelled
                            }
                        });
                    } else {
                        customUniversitas = null;
                    }
                });

                // On form submit, set the value if customUniversitas is set
                asalUniversitasSelect.form.addEventListener("submit", function(e) {
                    if (asalUniversitasSelect.value === "Lainnya" && customUniversitas) {
                        // Create a hidden input to send the custom value
                        let hiddenInput = document.createElement("input");
                        hiddenInput.type = "hidden";
                        hiddenInput.name = "asal_universitas";
                        hiddenInput.value = customUniversitas;
                        this.appendChild(hiddenInput);
                        // Remove the name from the select so it doesn't submit "Lainnya"
                        asalUniversitasSelect.removeAttribute("name");
                    }
                });
            }
        });
    </script>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Sukses!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#3085d6',
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                confirmButtonColor: '#d33',
            });
        </script>
    @endif
@endsection
