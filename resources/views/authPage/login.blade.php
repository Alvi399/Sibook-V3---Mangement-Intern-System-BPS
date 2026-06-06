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
                Masuk ke Akun Anda
            </h1>
            <p class="text-gray-600">Silakan masuk untuk melanjutkan</p>
        </div>
        <!-- Login Form -->
        <form action="/login" class="space-y-6" method="POST">
            @csrf
            <!-- Username Field -->
            <div class="relative">
                <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <i class="ri-user-line text-gray-400"></i>
                        </div>
                    </div>
                    <input type="text" id="username" name="username"
                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm"
                        placeholder="Masukkan username Anda" required />
                </div>
            </div>
            <!-- Password Field -->
            <div class="relative">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <div class="relative">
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
            <!-- Login Button -->
            <button type="submit"
                class="w-full bg-primary text-white py-3 px-4 !rounded-button font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition-all duration-200 cursor-pointer">
                Masuk
            </button>
            <!-- Register Link -->
            <div class="text-center pt-4 border-t border-gray-200">
                <p class="text-gray-600 text-sm">
                    Belum punya akun?
                    <a href="/register"
                        class="text-primary font-medium hover:text-blue-700 transition-colors duration-200 cursor-pointer">
                        Daftar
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
</body>

</html>
