<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sibook - Login</title>
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />
    <link rel="icon" type="image/png" href="{{ asset('images/sibooklogo.png') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css" rel="stylesheet" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#2B78E4",
                        secondary: "#FF5722",
                    },
                    borderRadius: {
                        none: "0px",
                        sm: "4px",
                        DEFAULT: "8px",
                        md: "12px",
                        lg: "16px",
                        xl: "20px",
                        "2xl": "24px",
                        "3xl": "32px",
                        full: "9999px",
                        button: "8px",
                    },
                    fontFamily: {
                        inter: ["Inter", "sans-serif"],
                        pacifico: ["Pacifico", "serif"],
                    },
                },
            },
        };
    </script>
    <style>
        :where([class^="ri-"])::before {
            content: "\f3c2";
        }

        body {
            font-family: "Inter", sans-serif;
        }
    </style>
</head>

<body class="bg-white min-h-screen">
    <!-- Header -->
    <header class="w-full bg-white shadow-sm px-6 py-4">
        <div class="flex items-center justify-between max-w-md mx-auto">
            <div class="flex items-center space-x-4">
                <a href="/">
                    <img src="{{ asset('images/sibooklogo.png') }}" alt="Sibook Logo" class="h-8 sm:h-10 w-auto">
                </a>
            </div>
            <div class="flex items-center space-x-4">
                <img src="{{ asset('images/logobps.jpeg') }}" alt="BPS Logo" class="h-8 sm:h-10 w-auto">
            </div>
        </div>
    </header>
    <!-- Main Content -->
    <main class="px-6 py-8 max-w-md mx-auto">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">
                Daftar Akun Anda
            </h1>
            <p class="text-gray-600">
                Buat akun untuk memulai sibook
            </p>
        </div>
        <!-- Register Form -->
        <form class="space-y-6" method="POST" action="/register">
            @csrf
            <!-- Full Name Field -->
            <div class="relative">
                <label for="fullName" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <i class="ri-user-line text-gray-400"></i>
                        </div>
                    </div>
                    <input type="text" id="fullName" name="name"
                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm"
                        placeholder="Masukkan nama lengkap Anda" required value="{{ old('name') }}" />
                </div>
            </div>
            <!-- Email Field -->
            <div class="relative">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <i class="ri-mail-line text-gray-400"></i>
                        </div>
                    </div>
                    <input type="email" id="email" name="email"
                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm"
                        placeholder="Masukkan email Anda" required value="{{ old('email') }}" />
                </div>
            </div>
            <!-- Username Field -->
            <div class="relative">
                <label for="regUsername" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <i class="ri-at-line text-gray-400"></i>
                        </div>
                    </div>
                    <input type="text" id="regUsername" name="username"
                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm"
                        placeholder="Pilih username unik" required value="{{ old('username') }}" />
                </div>
            </div>
            <!-- No Whatsapp Field -->
            <div class="relative">
                <label for="no_whatsapp" class="block text-sm font-medium text-gray-700 mb-2">No Whatsapp</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <i class="ri-whatsapp-line text-gray-400"></i>
                        </div>
                    </div>
                    <input type="number" id="no_whatsapp" name="no_whatsapp"
                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm"
                        placeholder="Masukkan nomor Whatsapp Anda" required value="{{ old('no_whatsapp') }}" />
                </div>
            </div>
            <!-- Asal Universitas Field -->
            <div class="relative">
                <label for="asal_universitas" class="block text-sm font-medium text-gray-700 mb-2">Asal
                    Universitas</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <i class="ri-building-line text-gray-400"></i>
                        </div>
                    </div>
                    <select id="asal_universitas" name="asal_universitas"
                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm"
                        required>
                        <option value="" disabled selected>-- Pilih asal universitas Anda --</option>

                        {{-- Universitas di Jawa Barat --}}
                        <optgroup label="Jawa Barat">
                            <option value="Institut Teknologi Bandung"
                                {{ old('asal_universitas') == 'Institut Teknologi Bandung' ? 'selected' : '' }}>Institut
                                Teknologi Bandung</option>
                            <option value="Universitas Padjadjaran"
                                {{ old('asal_universitas') == 'Universitas Padjadjaran' ? 'selected' : '' }}>Universitas
                                Padjadjaran</option>
                            <option value="Universitas Pendidikan Indonesia"
                                {{ old('asal_universitas') == 'Universitas Pendidikan Indonesia' ? 'selected' : '' }}>
                                Universitas Pendidikan Indonesia</option>
                            <option value="Universitas Islam Bandung"
                                {{ old('asal_universitas') == 'Universitas Islam Bandung' ? 'selected' : '' }}>Universitas
                                Islam Bandung</option>
                            <option value="Universitas Telkom"
                                {{ old('asal_universitas') == 'Universitas Telkom' ? 'selected' : '' }}>Universitas Telkom
                            </option>
                            <option value="Universitas Gunadarma"
                                {{ old('asal_universitas') == 'Universitas Gunadarma' ? 'selected' : '' }}>Universitas
                                Gunadarma</option>
                        </optgroup>

                        {{-- Universitas di DKI Jakarta --}}
                        <optgroup label="DKI Jakarta">
                            <option value="Universitas Indonesia"
                                {{ old('asal_universitas') == 'Universitas Indonesia' ? 'selected' : '' }}>Universitas
                                Indonesia</option>
                            <option value="Universitas Negeri Jakarta"
                                {{ old('asal_universitas') == 'Universitas Negeri Jakarta' ? 'selected' : '' }}>Universitas
                                Negeri Jakarta</option>
                            <option value="Universitas Trisakti"
                                {{ old('asal_universitas') == 'Universitas Trisakti' ? 'selected' : '' }}>Universitas
                                Trisakti</option>
                            <option value="Universitas Tarumanagara"
                                {{ old('asal_universitas') == 'Universitas Tarumanagara' ? 'selected' : '' }}>Universitas
                                Tarumanagara</option>
                            <option value="Universitas Bina Nusantara"
                                {{ old('asal_universitas') == 'Universitas Bina Nusantara' ? 'selected' : '' }}>Universitas
                                Bina Nusantara</option>
                            <option value="Universitas Esa Unggul"
                                {{ old('asal_universitas') == 'Universitas Esa Unggul' ? 'selected' : '' }}>Universitas Esa
                                Unggul</option>
                        </optgroup>

                        {{-- Universitas di Jawa Tengah --}}
                        <optgroup label="Jawa Tengah">
                            <option value="Universitas Diponegoro"
                                {{ old('asal_universitas') == 'Universitas Diponegoro' ? 'selected' : '' }}>Universitas
                                Diponegoro</option>
                            <option value="Universitas Negeri Semarang"
                                {{ old('asal_universitas') == 'Universitas Negeri Semarang' ? 'selected' : '' }}>Universitas
                                Negeri Semarang</option>
                            <option value="Universitas Jenderal Soedirman"
                                {{ old('asal_universitas') == 'Universitas Jenderal Soedirman' ? 'selected' : '' }}>
                                Universitas Jenderal Soedirman</option>
                            <option value="Universitas Islam Sultan Agung"
                                {{ old('asal_universitas') == 'Universitas Islam Sultan Agung' ? 'selected' : '' }}>
                                Universitas Islam Sultan Agung</option>
                            <option value="Universitas Muhammadiyah Surakarta"
                                {{ old('asal_universitas') == 'Universitas Muhammadiyah Surakarta' ? 'selected' : '' }}>
                                Universitas Muhammadiyah Surakarta</option>
                        </optgroup>

                        {{-- Universitas di DI Yogyakarta --}}
                        <optgroup label="Yogyakarta">
                            <option value="Universitas Gadjah Mada"
                                {{ old('asal_universitas') == 'Universitas Gadjah Mada' ? 'selected' : '' }}>Universitas
                                Gadjah Mada</option>
                            <option value="Universitas Negeri Yogyakarta"
                                {{ old('asal_universitas') == 'Universitas Negeri Yogyakarta' ? 'selected' : '' }}>
                                Universitas Negeri Yogyakarta</option>
                            <option value="Universitas Islam Indonesia"
                                {{ old('asal_universitas') == 'Universitas Islam Indonesia' ? 'selected' : '' }}>Universitas
                                Islam Indonesia</option>
                            <option value="Universitas Ahmad Dahlan"
                                {{ old('asal_universitas') == 'Universitas Ahmad Dahlan' ? 'selected' : '' }}>Universitas
                                Ahmad Dahlan</option>
                            <option value="Universitas Atma Jaya Yogyakarta"
                                {{ old('asal_universitas') == 'Universitas Atma Jaya Yogyakarta' ? 'selected' : '' }}>
                                Universitas Atma Jaya Yogyakarta</option>
                        </optgroup>

                        {{-- Universitas di Jawa Timur --}}
                        <optgroup label="Jawa Timur">
                            <option value="Universitas Airlangga"
                                {{ old('asal_universitas') == 'Universitas Airlangga' ? 'selected' : '' }}>Universitas
                                Airlangga</option>
                            <option value="Institut Teknologi Sepuluh Nopember"
                                {{ old('asal_universitas') == 'Institut Teknologi Sepuluh Nopember' ? 'selected' : '' }}>
                                Institut Teknologi Sepuluh Nopember</option>
                            <option value="Universitas Brawijaya"
                                {{ old('asal_universitas') == 'Universitas Brawijaya' ? 'selected' : '' }}>Universitas
                                Brawijaya</option>
                            <option value="Universitas Negeri Malang"
                                {{ old('asal_universitas') == 'Universitas Negeri Malang' ? 'selected' : '' }}>Universitas
                                Negeri Malang</option>
                            <option value="Universitas Islam Negeri Sunan Ampel"
                                {{ old('asal_universitas') == 'Universitas Islam Negeri Sunan Ampel' ? 'selected' : '' }}>
                                Universitas Islam Negeri Sunan Ampel</option>
                            <option value="Universitas Muhammadiyah Malang"
                                {{ old('asal_universitas') == 'Universitas Muhammadiyah Malang' ? 'selected' : '' }}>
                                Universitas Muhammadiyah Malang</option>
                            <option value="Universitas Negeri Surabaya"
                                {{ old('asal_universitas') == 'Universitas Negeri Surabaya' ? 'selected' : '' }}>Universitas
                                Negeri Surabaya</option>
                            <option value="Universitas Trunojoyo Madura"
                                {{ old('asal_universitas') == 'Universitas Trunojoyo Madura' ? 'selected' : '' }}>Universitas
                                Trunojoyo Madura</option>
                            <option value="Universitas Bhayangkara Surabaya"
                                {{ old('asal_universitas') == 'Universitas Bhayangkara Surabaya' ? 'selected' : '' }}>
                                Universitas
                                Bhayangkara Surabaya</option>
                            <option value="Universitas Surabaya"
                                {{ old('asal_universitas') == 'Universitas Surabaya' ? 'selected' : '' }}>Universitas
                                Surabaya</option>
                            <option value="UPN Veteran Jawa Timur"
                                {{ old('asal_universitas') == 'UPN Veteran Jawa Timur' ? 'selected' : '' }}>UPN Veteran Jawa Timur</option>
                        </optgroup>
                        <option value="Lainnya" {{ old('asal_universitas') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>
            </div>

            <!-- Tanggal Lahir Field -->
            <div class="relative">
                <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Lahir</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <i class="ri-calendar-line text-gray-400"></i>
                        </div>
                    </div>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm"
                        placeholder="Masukkan tanggal lahir Anda" required value="{{ old('tanggal_lahir') }}" />
                </div>
            </div>

            <!-- Jenis Kelamin gunakan radio Field -->
            <div class="relative">
                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kelamin</label>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center">
                        <input type="radio" id="jenis_kelamin_laki" name="jenis_kelamin" value="Laki-laki"
                            class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded-full"
                            {{ old('jenis_kelamin') == 'Laki-laki' ? 'checked' : '' }} required />
                        <label for="jenis_kelamin_laki" class="ml-2 text-sm text-gray-700">Laki-laki</label>
                    </div>
                    <div class="flex items-center">
                        <input type="radio" id="jenis_kelamin_perempuan" name="jenis_kelamin" value="Perempuan"
                            class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded-full"
                            {{ old('jenis_kelamin') == 'Perempuan' ? 'checked' : '' }} required />
                        <label for="jenis_kelamin_perempuan" class="ml-2 text-sm text-gray-700">Perempuan</label>
                    </div>
                </div>
            </div>

            <!-- Tanggal Masuk dan Tanggal Keluar Field -->
            {{-- split 2 --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="relative">
                    <label for="tanggal_masuk" class="block text-sm font-medium text-gray-700 mb-2">Tanggal
                        Masuk</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-calendar-check-line text-gray-400"></i>
                            </div>
                        </div>
                        <input type="date" id="tanggal_masuk" name="tanggal_masuk"
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm"
                            placeholder="Masukkan tanggal masuk Anda" required value="{{ old('tanggal_masuk') }}" />
                    </div>
                </div>
                <div class="relative">
                    <label for="tanggal_keluar" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Keluar
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-calendar-close-line text-gray-400"></i>
                            </div>
                        </div>
                        <input type="date" id="tanggal_keluar" name="tanggal_keluar"
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm"
                            placeholder="Masukkan tanggal keluar Anda" required
                            value="{{ old('tanggal_keluar') }}" />
                    </div>
                </div>
            </div>

            <!-- Password Field -->
            <!-- Password Field -->
            <div class="relative">
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <span class="text-xs text-gray-400">(Min. 5 Karakter)</span>
                <div class="relative mt-3">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <i class="ri-lock-line text-gray-400"></i>
                        </div>
                    </div>
                    <input type="password" id="password" name="password"
                        class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm"
                        placeholder="Masukkan password Anda" required />
                    <button type="button" id="togglePassword"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <i class="ri-eye-off-line text-gray-400" id="eyeIcon"></i>
                        </div>
                    </button>
                </div>
            </div>
            <!-- Register Button -->
            <button type="submit"
                class="w-full bg-primary text-white py-3 px-4 !rounded-button font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition-all duration-200 cursor-pointer">
                Daftar
            </button>
            <!-- Login Link -->
            <div class="text-center pt-4 border-t border-gray-200">
                <p class="text-gray-600 text-sm">
                    Sudah punya akun?
                    <a href="/login"
                        class="text-primary font-medium hover:text-blue-700 transition-colors duration-200 cursor-pointer">
                        Masuk
                    </a>
                </p>
            </div>
        </form>
    </main>
    <script id="passwordToggle">
        document.addEventListener("DOMContentLoaded", function() {
            const togglePassword = document.getElementById("togglePassword");
            const passwordInput = document.getElementById("password");
            const eyeIcon = document.getElementById("eyeIcon");
            if (togglePassword && passwordInput && eyeIcon) {
                togglePassword.addEventListener("click", function() {
                    const type =
                        passwordInput.getAttribute("type") === "password" ?
                        "text" :
                        "password";
                    passwordInput.setAttribute("type", type);
                    if (type === "text") {
                        eyeIcon.className = "ri-eye-line text-gray-400";
                    } else {
                        eyeIcon.className = "ri-eye-off-line text-gray-400";
                    }
                });
            }
        });
    </script>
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
                                    Swal.showValidationMessage('Nama universitas tidak boleh kosong');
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

    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal!',
                html: `
                <ul style="text-align: left;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            `,
                confirmButtonColor: '#d33',
            });
        </script>
    @endif
</body>

</html>
