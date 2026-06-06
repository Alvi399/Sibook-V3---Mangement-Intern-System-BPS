@extends('userPage.layouts.main')
@section('content')
    <div class="content-area px-4 py-4">
        <div class="bg-white rounded-3xl shadow-lg p-4 sm:p-8 mt-12">
            <form action="/form-perizinan" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="font-medium">Nama</label>
                    <input type="text" value="{{ auth()->user()->name }}" class="w-full border p-2 rounded" disabled>
                </div>
                <div class="mb-4">
                    <label class="font-medium">Asal Universitas</label>
                    <input type="text" value="{{ auth()->user()->asal_universitas }}" class="w-full border p-2 rounded"
                        disabled>
                </div>
                <div class="mb-4">
                    <label class="font-medium">Tanggal Izin</label>
                    <input type="date" name="tanggal_izin" class="w-full border p-2 rounded" required>
                </div>
                <div class="mb-4">
                    <label class="font-medium">Keterangan Izin</label>
                    <select name="keterangan_izin" class="w-full border p-2 rounded" required>
                        <option value="">Pilih Keterangan Izin</option>
                        <option value="Sakit (Dengan Surat Dokter)">Sakit (Dengan Surat Dokter)</option>
                        <option value="Sakit (Tanpa Surat Dokter)">Sakit (Tanpa Surat Dokter)</option>
                        <option value="Kepentingan Keluarga">Kepentingan Keluarga</option>
                        <option value="Kepentingan Kampus">Kepentingan Kampus</option>
                        <option value="Kepentingan Setengah Hari">Kepentingan Lainnya (Setengah Hari)</option>
                        <option value="Kepentingan Lainnya (Beberapa Jam)">Kepentingan Lainnya (Beberapa Jam)</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="font-medium">Bukti Dalam Bentuk Foto</label>
                    <input type="file" name="bukti" class="w-full border p-2 rounded" required>
                </div>
                <div class="text-right pt-2">
                    <button type="submit" class="bg-primary text-white px-4 py-2 rounded-md hover:bg-primary/90">
                        Kirim Ketidakhadiran
                    </button>
                </div>
            </form>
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
