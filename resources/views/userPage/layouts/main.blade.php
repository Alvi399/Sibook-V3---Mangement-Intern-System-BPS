<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiBook</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4F46E5',
                        secondary: '#10B981'
                    },
                    borderRadius: {
                        'none': '0px',
                        'sm': '4px',
                        DEFAULT: '8px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '20px',
                        '2xl': '24px',
                        '3xl': '32px',
                        'full': '9999px',
                        'button': '8px'
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/sibooklogo.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
    <style>
        :where([class^="ri-"])::before {
            content: "\f3c2";
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f9fafb;
        }

        .clock {
            font-variant-numeric: tabular-nums;
        }

        .content-area {
            padding-top: 60px;
            padding-bottom: 60px;
        }
    </style>
</head>

<body>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <!-- Nav Bar -->
    @include('userPage.partials.navbar')
    <!-- Content Area -->
    @yield('content')
    <!-- Tab Bar -->
    @include('userPage.partials.tab')
    <!-- Scripts -->
    <script id="clockUpdate">
        document.addEventListener('DOMContentLoaded', function() {
            const updateClock = () => {
                const now = new Date();
                const timeDisplay = document.getElementById('currentTime');
                timeDisplay.textContent = now.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
            };
            setInterval(updateClock, 1000);
            updateClock();
            const dateDisplay = document.getElementById('currentDate');
            const options = {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            };
            dateDisplay.textContent = new Date().toLocaleDateString('id-ID', options);
        });
    </script>
    <script id="attendanceControl">
        document.addEventListener('DOMContentLoaded', function() {
            const checkInBtn = document.getElementById('checkInBtn');
            const checkOutBtn = document.getElementById('checkOutBtn');
            const checkInTime = document.getElementById('checkInTime');
            const checkOutTime = document.getElementById('checkOutTime');
            const checkInStatus = document.getElementById('checkInStatus');
            const checkOutStatus = document.getElementById('checkOutStatus');
            let hasCheckedIn = false;
            checkInBtn.addEventListener('click', function() {
                if (!hasCheckedIn) {
                    const now = new Date();
                    const time = now.toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                    checkInTime.textContent = time;
                    checkInStatus.textContent = 'Sudah Check In';
                    checkInStatus.className =
                        'text-xs px-2 py-0.5 bg-green-100 text-green-800 rounded-full';
                    checkInBtn.classList.add('bg-gray-100', 'text-gray-400');
                    checkInBtn.classList.remove('bg-primary', 'text-white');
                    checkInBtn.disabled = true;
                    checkOutBtn.classList.add('bg-primary', 'text-white');
                    checkOutBtn.classList.remove('bg-gray-100', 'text-gray-400');
                    checkOutBtn.disabled = false;
                    hasCheckedIn = true;
                }
            });
            checkOutBtn.addEventListener('click', function() {
                if (hasCheckedIn) {
                    const now = new Date();
                    const time = now.toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                    checkOutTime.textContent = time;
                    checkOutStatus.textContent = 'Sudah Check Out';
                    checkOutStatus.className =
                        'text-xs px-2 py-0.5 bg-green-100 text-green-800 rounded-full';
                    checkOutBtn.classList.add('bg-gray-100', 'text-gray-400');
                    checkOutBtn.classList.remove('bg-primary', 'text-white');
                    checkOutBtn.disabled = true;
                }
            });
        });
    </script>
    <script id="logbookControl">
        document.addEventListener('DOMContentLoaded', function() {
            const categoryButtons = document.querySelectorAll('.category-btn');
            let selectedCategory = null;
            categoryButtons.forEach(button => {
                button.addEventListener('click', function() {
                    categoryButtons.forEach(btn => {
                        btn.classList.remove('border-primary');
                    });
                    this.classList.add('border-primary');
                    selectedCategory = this.querySelector('span').textContent;
                });
            });
            const logbookForm = document.getElementById('logbookForm');
            logbookForm.addEventListener('submit', function(e) {
                e.preventDefault();
                if (!selectedCategory) {
                    const notification = document.createElement('div');
                    notification.className =
                        'fixed top-4 left-1/2 transform -translate-x-1/2 bg-red-100 text-red-800 px-4 py-2 rounded-lg text-sm';
                    notification.textContent = 'Pilih kategori kegiatan terlebih dahulu';
                    document.body.appendChild(notification);
                    setTimeout(() => notification.remove(), 3000);
                    return;
                }
                const formData = new FormData(this);
                formData.append('category', selectedCategory);
            });
        });
    </script>
</body>

</html>
