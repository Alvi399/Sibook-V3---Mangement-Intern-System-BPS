{{-- @dd($pengumumans) --}}
@extends('userPage.layouts.main')
@section('content')
    <div class="content-area px-4">
        <!-- Attendance Section -->
        <div class="mb-6">
            <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
                <div class="flex items-center mb-4">
                    @php
                        $user = Auth::user();
                        $initials = collect(explode(' ', $user->name))
                            ->map(fn($n) => strtoupper(substr($n, 0, 1)))
                            ->take(2)
                            ->implode('');
                    @endphp
                    <div
                        class="w-12 h-12 bg-primary rounded-full flex items-center justify-center text-white text-lg font-medium mr-3">
                        {{ $initials }}
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold">{{ $user->name }}</h2>
                        <p class="text-sm text-gray-600">{{ $user->asal_universitas }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 mb-2">
                    <div class="bg-gray-50 p-3 rounded">
                        <p class="text-xs text-gray-500 mb-1">Email</p>
                        <p class="text-sm font-medium truncate">{{ $user->email }}</p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded">
                        <p class="text-xs text-gray-500 mb-1">WhatsApp</p>
                        <p class="text-sm font-medium">
                            +62 {{ ltrim($user->no_whatsapp, '0') }}
                        </p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded">
                        <p class="text-xs text-gray-500 mb-1">Periode</p>
                        <p class="text-sm font-medium">
                            {{ \Carbon\Carbon::parse($user->tanggal_masuk)->translatedFormat('j F Y') }} -
                            {{ \Carbon\Carbon::parse($user->tanggal_keluar)->translatedFormat('j F Y') }}
                        </p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded">
                        <p class="text-xs text-gray-500 mb-1">Tim / Divisi</p>
                        <p class="text-sm font-medium">
                            {{ $user->tim_divisi ?? '-' }}
                        </p>
                    </div>
                </div>
                <div class="bg-gray-50 p-3 rounded mb-2">
                    <div class="flex justify-between items-center">
                        <p class="text-xs text-gray-500 mb-5">Status Presensi Hari Ini</p>
                    </div>
                    <div class="flex justify-between mt-1">
                        <div class="text-start">
                            <p class="text-xs text-gray-500">Datang</p>
                            @if (empty($presensiToday->jam_datang))
                                <p class="text-sm font-medium">--:--</p>
                                <span class="text-xs px-2 py-1 bg-gray-100 text-gray-600 rounded-full">Belum Absen</span>
                            @else
                                <p class="text-sm font-medium">
                                    {{ \Carbon\Carbon::parse($presensiToday->jam_datang)->translatedFormat('H:i') }}</p>
                                <span
                                    class="text-xs px-2 py-1 
                                    @if ($presensiToday->status_datang == 'Terlambat') bg-red-100 text-red-800
                                    @elseif($presensiToday->status_datang == 'Ontime') bg-green-100 text-green-800
                                    @else bg-gray-100 text-gray-600 @endif
                                    rounded-full">
                                    {{ $presensiToday->status_datang ?? 'Belum Absen' }}
                                </span>
                            @endif
                        </div>
                        <div class="text-end">
                            <p class="text-xs text-gray-500">Pulang</p>
                            @if (empty($presensiToday->jam_pulang))
                                <p class="text-sm font-medium">--:--</p>
                                <span class="text-xs px-2 py-1 bg-gray-100 text-gray-600 rounded-full">Belum Absen</span>
                            @else
                                <p class="text-sm font-medium">{{ \Carbon\Carbon::parse($presensiToday->jam_pulang)->translatedFormat('H:i') }}</p>
                                <span
                                    class="text-xs px-2 py-1 
                                    @if ($presensiToday->status_pulang == 'Pulang Awal') bg-yellow-100 text-yellow-800
                                    @elseif($presensiToday->status_pulang == 'Ontime') bg-green-100 text-green-800
                                    @else bg-gray-100 text-gray-600 @endif
                                    rounded-full">
                                    {{ $presensiToday->status_pulang ?? 'Belum Absen' }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <!-- Quick Stats -->
            <div class="grid grid-cols-3 gap-3 mb-4">
                <div class="bg-white rounded-lg shadow-sm p-3 flex flex-col items-center">
                    <div class="w-8 h-8 flex items-center justify-center bg-blue-100 rounded-full mb-1">
                        <i class="ri-time-line ri-lg text-primary"></i>
                    </div>
                    <p class="text-xs text-gray-600">Presensi</p>
                    <p class="text-lg font-semibold">{{ $presensiAllCount }}/{{ $user->total_hari_kerja }}</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-3 flex flex-col items-center">
                    <div class="w-8 h-8 flex items-center justify-center bg-green-100 rounded-full mb-1">
                        <i class="ri-book-2-line ri-lg text-secondary"></i>
                    </div>
                    <p class="text-xs text-gray-600">Logbook</p>
                    <p class="text-lg font-semibold">{{ $logbookCount }}</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-3 flex flex-col items-center">
                    <div class="w-8 h-8 flex items-center justify-center bg-purple-100 rounded-full mb-1">
                        <i class="ri-calendar-event-line ri-lg text-purple-600"></i>
                    </div>
                    <p class="text-xs text-gray-600">Agenda</p>
                    <p class="text-lg font-semibold">{{ $agendaCount }}</p>
                </div>
            </div>
            <!-- Pengumuman Terkini -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="font-semibold">Pengumuman Terkini</h3>
                </div>
                @foreach ($pengumumans as $pengumuman)
                    @if ($pengumuman->tingkat_urgensi == 'Umum')
                        <div class="bg-gray-50 border border-gray-100 rounded-lg p-3 mb-3">
                            <div class="flex items-start">
                                <div class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-full mr-2 mt-0.5">
                                    <i class="ri-calendar-event-line ri-lg text-gray-600"></i>
                                </div>
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <h4 class="text-sm font-medium">{{ $pengumuman->judul_pengumuman }}</h4>
                                    </div>
                                    @if (!empty($pengumuman->untuk_tanggal))
                                        <span class="text-xs text-gray-500">Untuk Tanggal :
                                            {{ \Carbon\Carbon::parse($pengumuman->untuk_tanggal)->format('d M Y') }}</span>
                                    @endif
                                    <p class="text-xs text-gray-600 mb-1">{{ $pengumuman->isi_pengumuman }}</p>
                                    <span class="text-xs px-2 py-0.5 bg-gray-100 text-gray-800 rounded-full">Umum</span>
                                </div>
                            </div>
                        </div>
                    @elseif($pengumuman->tingkat_urgensi == 'Penting')
                        <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 mb-3">
                            <div class="flex items-start">
                                <div class="w-8 h-8 flex items-center justify-center bg-blue-100 rounded-full mr-2 mt-0.5">
                                    <i class="ri-information-line ri-lg text-primary"></i>
                                </div>
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <h4 class="text-sm font-medium">{{ $pengumuman->judul_pengumuman }}</h4>
                                    </div>
                                    @if (!empty($pengumuman->untuk_tanggal))
                                        <span class="text-xs text-gray-500">Untuk Tanggal :
                                            {{ \Carbon\Carbon::parse($pengumuman->untuk_tanggal)->format('d M Y') }}</span>
                                    @endif
                                    <p class="text-xs text-gray-600 mb-1">{{ $pengumuman->isi_pengumuman }}</p>
                                    <span class="text-xs px-2 py-0.5 bg-blue-100 text-blue-800 rounded-full">Penting</span>
                                </div>
                            </div>
                        </div>
                    @elseif($pengumuman->tingkat_urgensi == 'Sangat Penting')
                        <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-3">
                            <div class="flex items-start">
                                <div class="w-8 h-8 flex items-center justify-center bg-red-100 rounded-full mr-2 mt-0.5">
                                    <i class="ri-error-warning-line ri-lg text-red-600"></i>
                                </div>
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <h4 class="text-sm font-medium">{{ $pengumuman->judul_pengumuman }}</h4>
                                    </div>
                                    @if (!empty($pengumuman->untuk_tanggal))
                                        <span class="text-xs text-gray-500">Untuk Tanggal :
                                            {{ \Carbon\Carbon::parse($pengumuman->untuk_tanggal)->format('d M Y') }}</span>
                                    @endif
                                    <p class="text-xs text-gray-600 mb-1">{{ $pengumuman->isi_pengumuman }}</p>
                                    <span class="text-xs px-2 py-0.5 bg-red-100 text-red-800 rounded-full font-bold">!!
                                        Sangat Penting</span>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
            <!-- Agenda Mendatang -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="font-semibold">Agenda Mendatang</h3>
                    <a href="/agenda" class="text-xs text-primary">Lihat Semua</a>
                </div>
                <div class="space-y-3">
                    @foreach ($agendas as $agenda)
                        <div class="flex items-center">
                            <div
                                class="w-10 h-10 bg-primary bg-opacity-10 rounded-lg flex flex-col items-center justify-center mr-3">
                                <span
                                    class="text-xs font-medium text-primary">{{ \Carbon\Carbon::parse($agenda->tanggal)->format('d') }}</span>
                                <span
                                    class="text-xs text-primary">{{ \Carbon\Carbon::parse($agenda->tanggal)->format('M') }}</span>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-sm font-medium">{{ $agenda->nama_agenda }}</h4>
                                <span class="text-xs text-gray-500">
                                    {{ \Carbon\Carbon::parse($agenda->jam)->format('H:i') }}
                                </span>
                                <p class="text-xs text-gray-600">
                                    {{ $agenda->deskripsi }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <!-- Logbook Terbaru -->
            <div class="bg-white rounded-lg shadow-sm p-4">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="font-semibold">Logbook Terbaru</h3>
                    <a href="/logbook" class="text-xs text-primary">Lihat Semua</a>
                </div>
                <div class="space-y-3">
                    @foreach ($logbooks as $logbook)
                        <div
                            class="border-l-2 
                            @if ($logbook->status == 'Selesai') border-green-500 
                            @elseif($logbook->status == 'Belum Selesai') border-yellow-500 
                            @else border-gray-300 @endif
                            pl-3 py-1">
                            <div class="flex justify-between items-center">
                                <h4 class="text-sm font-medium">{{ $logbook->jenis_kegiatan }}</h4>
                                <span
                                    class="text-xs px-2 py-0.5 rounded-full
                                    @if ($logbook->status == 'Selesai') bg-green-100 text-green-800
                                    @elseif($logbook->status == 'Belum Selesai') bg-yellow-100 text-yellow-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ $logbook->status }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-600 mt-1 mb-1">{{ $logbook->deskripsi_kegiatan }}</p>
                            <div class="flex flex-col sm:flex-row sm:justify-between text-xs text-gray-500 gap-1">
                                <span>
                                    Tanggal Mulai:
                                    {{ \Carbon\Carbon::parse($logbook->tanggal_pengerjaan)->format('d M Y') }}
                                    • Jam: {{ \Carbon\Carbon::parse($logbook->jam_mulai)->format('H:i') }}
                                </span>
                                <span>
                                    Tanggal Selesai:
                                    {{ \Carbon\Carbon::parse($logbook->tanggal_selesai)->format('d M Y') }}
                                    • Jam: {{ \Carbon\Carbon::parse($logbook->jam_selesai)->format('H:i') }}
                                </span>
                                <span>
                                    Petugas: {{ $logbook->petugas->nama ?? '-' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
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
