@extends('userPage.layouts.main')
@section('content')
    <div class="content-area px-4">
        <div class="mb-6">
            <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h2 class="text-lg font-semibold">Presensi Hari Ini</h2>
                        <p class="text-sm text-gray-600" id="currentDate">Senin, 16 Juni 2025</p>
                    </div>
                    <div class="clock text-2xl font-semibold text-primary" id="currentTime">
                        00:00:00
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div class="bg-gray-50 rounded-lg p-3">
                        <p class="text-xs text-gray-500 mb-1">Jam Datang</p>
                        <p class="text-sm font-medium" id="checkInTime">
                            {{ $presensiToday && $presensiToday->jam_datang ? \Carbon\Carbon::parse($presensiToday->jam_datang)->translatedFormat('H:i') : '--:--' }}
                        </p>
                        <span
                            class="text-xs px-2 py-0.5 rounded-full
                            @if ($presensiToday && $presensiToday->jam_datang) @if ($presensiToday->status_datang == 'Terlambat')
                                    bg-red-100 text-red-600
                                @elseif ($presensiToday->status_datang == 'Manual')
                                    bg-gray-100 text-gray-600
                                @else
                                    bg-green-100 text-green-600 @endif
@else
bg-gray-100 text-gray-800
                            @endif"
                            id="checkInStatus">
                            @if ($presensiToday && $presensiToday->jam_datang)
                                @if ($presensiToday->status_datang == 'Terlambat')
                                    Terlambat
                                @elseif ($presensiToday->status_datang == 'Manual')
                                    Manual
                                @else
                                    Ontime
                                @endif
                            @else
                                Belum Check In
                            @endif
                        </span>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-3">
                        <p class="text-xs text-gray-500 mb-1">Jam Pulang</p>
                        <p class="text-sm font-medium" id="checkOutTime">
                            {{ $presensiToday && $presensiToday->jam_pulang ? \Carbon\Carbon::parse($presensiToday->jam_pulang)->translatedFormat('H:i') : '--:--' }}
                        </p>
                        <span
                            class="text-xs px-2 py-0.5 rounded-full
                            @if ($presensiToday && $presensiToday->jam_pulang) @if ($presensiToday->status_pulang == 'Pulang Awal')
                                    bg-yellow-100 text-yellow-600
                                @elseif ($presensiToday->status_pulang == 'Manual')
                                    bg-gray-100 text-gray-600
                                @else
                                    bg-green-100 text-green-600 @endif
@else
bg-gray-100 text-gray-800
                            @endif"
                            id="checkOutStatus">
                            @if ($presensiToday && $presensiToday->jam_pulang)
                                @if ($presensiToday->status_pulang == 'Pulang Awal')
                                    Pulang Awal
                                @elseif ($presensiToday->status_pulang == 'Manual')
                                    Manual
                                @else
                                    Ontime
                                @endif
                            @else
                                Belum Check Out
                            @endif
                        </span>
                    </div>
                </div>
                <form action="/presensi" id="formPresensi" method="POST">
                    <div class="grid grid-cols-2 gap-3">
                        @csrf
                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">
                        <input type="hidden" name="button_absen" id="button_absen_hidden">
                        <button name="button_absen" type="button" onclick="setAbsenType(this)" value="datang"
                            class="flex items-center justify-center py-2 px-4 rounded-button font-medium
                        {{ $presensiToday && $presensiToday->jam_datang ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'bg-primary text-white' }}"
                            @if ($presensiToday && $presensiToday->jam_datang) disabled @endif>
                            <i class="ri-login-circle-line ri-lg mr-2"></i>
                            Datang
                        </button>
                        <button name="button_absen" type="button" onclick="setAbsenType(this)" value="pulang"
                            class="flex items-center justify-center py-2 px-4 rounded-button font-medium
                        {{ isset($presensiToday->jam_pulang) ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'bg-primary text-white' }}"
                            @if (isset($presensiToday->jam_pulang)) disabled @endif>
                            <i class="ri-logout-circle-line ri-lg mr-2"></i>
                            Pulang
                        </button>
                    </div>
                </form>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-semibold">Presensi Manual</h2>
                    </div>
                </div>
                <div class="text-sm text-gray-600 mb-4">
                    Jika anda mengalami kendala dalam melakukan presensi otomatis, anda dapat menggunakan fitur presensi
                    manual dengan mengunggah bukti foto lokasi saat absen datang dan pulang. Presensi ini juga dapat
                    digunakan saat anda berada diluar area kantor karena tugas diluar kantor.
                </div>
                <button onclick="document.getElementById('myModal').classList.remove('hidden')"
                    class="bg-blue-600 text-white px-4 py-2 rounded">
                    Presensi
                </button>
                <div id="myModal"
                    class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
                    <div class="bg-white rounded-lg shadow-lg w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                        <form action="/presensi-manual" id="formPresensiManual" method="POST">
                            @csrf
                            <div class="sticky top-0 bg-white border-b border-gray-200 p-6 rounded-t-lg z-10">
                                <h2 class="text-xl font-semibold">Isi Presensi</h2>
                            </div>
                            {{-- Tipe Presensi --}}
                            <div class="pt-6 px-6">
                                <label for="manual_absen_type" class="block text-sm font-medium text-gray-700 mb-2">
                                    Tipe Presensi
                                </label>
                                <select name="type_manual" id="manual_absen_type"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="datang">Datang</option>
                                    <option value="pulang">Pulang</option>
                                </select>
                            </div>
                            <div class="p-6 space-y-6">
                                {{-- Foto Bukti Absensi --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Foto Bukti Absensi <span class="text-red-500">*</span>
                                    </label>

                                    <div id="cameraSection">
                                        {{-- Preview Foto yang Sudah Diambil --}}
                                        <div id="photoPreview" class="hidden mb-4">
                                            <div class="relative inline-block w-full">
                                                <img id="capturedPhoto" src=""
                                                    class="w-full h-auto rounded-lg border-2 border-gray-300 shadow-md"
                                                    style="max-height: 400px; object-fit: contain;">
                                                <button type="button" onclick="retakePhoto()"
                                                    class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white rounded-full p-2 shadow-lg transition">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>

                                        {{-- Video Stream dari Kamera --}}
                                        <div id="cameraContainer" class="space-y-4">
                                            <div class="relative bg-black rounded-lg overflow-hidden">
                                                <video id="video" autoplay playsinline class="w-full h-auto"
                                                    style="transform: scaleX(-1); max-height: 400px;">
                                                </video>

                                                {{-- Loading Indicator --}}
                                                <div id="loadingCamera"
                                                    class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-70">
                                                    <div class="text-white text-center">
                                                        <svg class="animate-spin h-12 w-12 mx-auto mb-3" fill="none"
                                                            viewBox="0 0 24 24">
                                                            <circle class="opacity-25" cx="12" cy="12"
                                                                r="10" stroke="currentColor" stroke-width="4"></circle>
                                                            <path class="opacity-75" fill="currentColor"
                                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                            </path>
                                                        </svg>
                                                        <p class="text-lg">Memuat kamera...</p>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Tombol Ambil Foto --}}
                                            <button type="button" onclick="takePhoto()" id="btnCapture"
                                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg flex items-center justify-center gap-2 transition disabled:opacity-50 disabled:cursor-not-allowed"
                                                disabled>
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                <span id="btnCaptureText">Ambil Foto</span>
                                            </button>

                                            {{-- Error Message --}}
                                            <div id="errorMessage"
                                                class="hidden bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                                                <p class="font-medium">Error:</p>
                                                <p id="errorText" class="text-sm"></p>
                                            </div>
                                        </div>

                                        {{-- Hidden Input untuk menyimpan foto base64 --}}
                                        <input type="hidden" name="photo" id="photoInput" required>
                                    </div>
                                </div>

                                {{-- Lokasi (Hidden, otomatis terisi) --}}
                                <input type="hidden" name="latitude_manual" id="latitude_manual">
                                <input type="hidden" name="longitude_manual" id="longitude_manual">

                                {{-- Hidden Canvas --}}
                                <canvas id="canvas" class="hidden"></canvas>
                            </div>

                            {{-- Footer Sticky --}}
                            <div
                                class="sticky bottom-0 bg-gray-50 border-t border-gray-200 p-6 rounded-b-lg flex justify-end gap-3">
                                <button type="button"
                                    onclick="document.getElementById('myModal').classList.add('hidden')"
                                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg font-medium transition">
                                    Tutup
                                </button>
                                <button type="button" onclick="presensiManual(this)" value="manual"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium flex items-center gap-2 transition">
                                    <i class="ri-login-circle-line ri-lg"></i>
                                    Submit
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
            <!-- Attendance History -->
            <div class="bg-white rounded-lg shadow-sm p-4">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold">Riwayat Presensi 10 Hari Terakhir</h3>
                </div>
                <div class="space-y-3">
                    @foreach ($presensis as $presensi)
                        <div class="border-l-2 border-blue-500 pl-3 py-1">
                            <div class="flex justify-between items-center mb-1">
                                <span
                                    class="text-sm font-medium">{{ \Carbon\Carbon::parse($presensi->created_at)->translatedFormat('j F Y') }}</span>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <p class="text-xs text-gray-500">Datang</p>
                                    <p class="text-sm">
                                        {{ $presensi->jam_datang ? \Carbon\Carbon::parse($presensi->jam_datang)->translatedFormat('H:i') : '--:--' }}
                                    </p>
                                    @if ($presensi->status_datang == 'Terlambat')
                                        <span
                                            class="text-xs px-2 py-0.5 bg-red-100 text-red-600 rounded-full">Terlambat</span>
                                    @elseif($presensi->status_datang == 'Ontime')
                                        <span
                                            class="text-xs px-2 py-0.5 bg-green-100 text-green-600 rounded-full">Ontime</span>
                                    @else
                                        <span
                                            class="text-xs px-2 py-0.5 bg-gray-100 text-gray-600 rounded-full">{{ $presensi->status_datang }}</span>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Pulang</p>
                                    <p class="text-sm">
                                        {{ $presensi->jam_pulang ? \Carbon\Carbon::parse($presensi->jam_pulang)->translatedFormat('H:i') : '--:--' }}
                                    </p>
                                    @if ($presensi->status_pulang == 'Pulang Awal')
                                        <span class="text-xs px-2 py-0.5 bg-yellow-100 text-yellow-600 rounded-full">Pulang
                                            Awal</span>
                                    @elseif ($presensi->status_pulang == 'Ontime')
                                        <span
                                            class="text-xs px-2 py-0.5 bg-green-100 text-green-600 rounded-full">Ontime</span>
                                    @else
                                        <span
                                            class="text-xs px-2 py-0.5 bg-gray-100 text-gray-600 rounded-full">{{ $presensi->status_pulang }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <script>
        let absenType = null;

        function setAbsenType(button) {
            absenType = button.value;

            Swal.fire({
                title: 'Konfirmasi Absen',
                text: `Apakah kamu yakin ingin absen ${absenType}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Absen!',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
            }).then((result) => {
                if (result.isConfirmed) {
                    dapatkanLokasiDanSubmit();
                }
            });
        }

        function dapatkanLokasiDanSubmit() {
            const form = document.getElementById('formPresensi');
            const latitudeInput = document.getElementById('latitude');
            const longitudeInput = document.getElementById('longitude');
            const absenInput = document.getElementById('button_absen_hidden');

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    latitudeInput.value = position.coords.latitude;
                    longitudeInput.value = position.coords.longitude;
                    absenInput.value = absenType;
                    form.submit(); // ✅ submit setelah dapat lokasi & tipe absen
                }, function(error) {
                    Swal.fire('Gagal', 'Gagal mendapatkan lokasi.', 'error');
                });
            } else {
                Swal.fire('Error', 'Browser tidak mendukung geolokasi.', 'error');
            }
        }

        let stream = null;
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const photoInput = document.getElementById('photoInput');
        const loadingCamera = document.getElementById('loadingCamera');
        const btnCapture = document.getElementById('btnCapture');
        const errorMessage = document.getElementById('errorMessage');
        const errorText = document.getElementById('errorText');

        // Jalankan saat halaman load
        document.addEventListener('DOMContentLoaded', function() {
            startCamera();
        });

        // Fungsi untuk start kamera
        async function startCamera() {
            try {
                // Request akses kamera (prioritas kamera belakang untuk mobile)
                stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: 'environment', // 'user' untuk kamera depan
                        width: {
                            ideal: 1280
                        },
                        height: {
                            ideal: 720
                        }
                    }
                });

                video.srcObject = stream;
                loadingCamera.classList.add('hidden');
                btnCapture.disabled = false;
                errorMessage.classList.add('hidden');
            } catch (err) {
                console.error('Error accessing camera:', err);
                loadingCamera.classList.add('hidden');
                errorMessage.classList.remove('hidden');
                errorText.textContent = 'Tidak dapat mengakses kamera. Pastikan Anda memberikan izin akses kamera.';
            }
        }

        // Fungsi untuk ambil foto
        function takePhoto() {
            // Set canvas size sesuai video
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;

            // Draw video frame ke canvas (flip horizontal untuk mirror effect)
            const ctx = canvas.getContext('2d');
            ctx.translate(canvas.width, 0);
            ctx.scale(-1, 1);
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

            // Convert ke base64 (JPEG dengan quality 80%)
            const photoData = canvas.toDataURL('image/jpeg', 0.8);

            // Simpan ke hidden input
            photoInput.value = photoData;

            // Tampilkan preview
            document.getElementById('capturedPhoto').src = photoData;
            document.getElementById('photoPreview').classList.remove('hidden');
            document.getElementById('cameraContainer').classList.add('hidden');

            // Stop kamera
            stopCamera();
        }

        // Fungsi untuk retake foto
        function retakePhoto() {
            photoInput.value = '';
            document.getElementById('photoPreview').classList.add('hidden');
            document.getElementById('cameraContainer').classList.remove('hidden');
            startCamera();
        }

        // Fungsi untuk stop kamera
        function stopCamera() {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
                stream = null;
            }
        }

        // Cleanup kamera saat halaman ditutup
        window.addEventListener('beforeunload', function() {
            stopCamera();
        });

        // Validasi sebelum submit
        document.getElementById('formPresensiManual').addEventListener('submit', function(e) {
            if (!photoInput.value) {
                e.preventDefault();
                alert('Silakan ambil foto terlebih dahulu!');
                return false;
            }
        });

        function presensiManual(button) {
            const form = document.getElementById('formPresensiManual');
            const absenType = button.value;
            const absenSelect = document.getElementById('manual_absen_type');

            // Dapatkan lokasi sebelum submit
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    document.getElementById('latitude_manual').value = position.coords.latitude;
                    document.getElementById('longitude_manual').value = position.coords.longitude;
                    form.submit();
                }, function(error) {
                    Swal.fire('Gagal', 'Gagal mendapatkan lokasi.', 'error');
                });
            } else {
                Swal.fire('Error', 'Browser tidak mendukung geolokasi.', 'error');
            }
        }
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
