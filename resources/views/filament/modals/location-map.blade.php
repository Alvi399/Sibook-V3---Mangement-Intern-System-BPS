<div class="space-y-4">
    {{-- Info Presensi --}}
    <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div>
                <p class="text-gray-500 dark:text-gray-400">Nama</p>
                <p class="font-medium">{{ $user->name }}</p>
            </div>
            <div>
                <p class="text-gray-500 dark:text-gray-400">Waktu</p>
                <p class="font-medium">{{ $jam }}</p>
            </div>
        </div>
    </div>

    {{-- OpenStreetMap Embed dengan Marker --}}
    <div class="rounded-lg overflow-hidden border border-gray-300">
        <iframe width="100%" height="400" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"
            src="https://www.openstreetmap.org/export/embed.html?bbox={{ $longitude - 0.002 }},{{ $latitude - 0.002 }},{{ $longitude + 0.002 }},{{ $latitude + 0.002 }}&layer=mapnik&marker={{ $latitude }},{{ $longitude }}"
            style="border:0">
        </iframe>
    </div>

    {{-- Link Buka di Google Maps --}}
    <a href="https://www.google.com/maps?q={{ $latitude }},{{ $longitude }}" target="_blank"
        class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 text-sm font-medium">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
        </svg>
        Buka di Google Maps
    </a>
</div>
