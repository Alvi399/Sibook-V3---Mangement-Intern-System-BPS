@php
    $ext = strtolower(pathinfo($imageUrl, PATHINFO_EXTENSION));
    $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
    $isPdf   = $ext === 'pdf';
@endphp

<div class="flex flex-col items-center gap-4 py-2">
    @if($isImage)
        <img
            src="{{ $imageUrl }}"
            alt="Bukti Izin"
            class="rounded-lg shadow max-h-[32rem] max-w-full object-contain border border-gray-200"
            onerror="this.style.display='none'; document.getElementById('img-fallback').style.display='flex';"
        >
        <div
            id="img-fallback"
            style="display:none"
            class="flex flex-col items-center gap-3 p-6 bg-red-50 rounded-lg border border-red-200 text-red-600 text-sm"
        >
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="font-semibold">Gambar tidak dapat dimuat.</span>
            <span class="text-xs text-gray-500">Storage symlink mungkin belum terhubung di server.</span>
            <a href="{{ $imageUrl }}" target="_blank"
               class="mt-1 px-4 py-2 bg-red-600 text-white rounded text-sm font-semibold hover:bg-red-700 transition">
                Coba Buka Langsung
            </a>
        </div>

    @elseif($isPdf)
        <div class="w-full">
            <iframe
                src="{{ $imageUrl }}"
                class="w-full rounded-lg shadow border border-gray-200"
                style="height: 500px;"
            ></iframe>
            <a href="{{ $imageUrl }}" target="_blank"
               class="mt-3 inline-flex items-center gap-2 px-4 py-2 bg-amber-600 text-white rounded text-sm font-semibold hover:bg-amber-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                Buka PDF di Tab Baru
            </a>
        </div>

    @else
        <div class="flex flex-col items-center gap-3 p-8 bg-gray-50 rounded-lg border border-gray-200 text-gray-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span class="text-sm font-medium">Tipe file tidak dapat dipreview</span>
            <a href="{{ $imageUrl }}" target="_blank"
               class="px-4 py-2 bg-blue-600 text-white rounded text-sm font-semibold hover:bg-blue-700 transition">
                Unduh / Buka File
            </a>
        </div>
    @endif
</div>
