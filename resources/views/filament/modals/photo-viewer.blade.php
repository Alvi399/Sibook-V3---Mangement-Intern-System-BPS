<div class="flex flex-col items-center gap-4 py-4">
    <div class="border-[3px] border-ink shadow-hard overflow-hidden bg-white w-full max-w-lg mx-auto flex justify-center p-2">
        @if($photo)
            <img 
                src="{{ asset('storage/' . $photo) }}" 
                alt="Foto Presensi" 
                class="max-w-full h-auto max-h-[400px] object-contain min-w-[200px]"
                onerror="this.style.display='none'; document.getElementById('webrtc-fallback').style.display='flex';"
            >
            <div
                id="webrtc-fallback"
                style="display:none"
                class="flex-col items-center gap-3 p-6 bg-red-50 w-full text-center text-red-600 text-sm"
            >
                <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-semibold block mt-2">Gambar tidak dapat dimuat.</span>
                <span class="text-xs text-gray-500 block mb-3">Storage mungkin belum tersinkronisasi.</span>
                <a href="{{ asset('storage/' . $photo) }}" target="_blank"
                   class="inline-block px-4 py-2 bg-red-600 text-white rounded text-sm font-semibold hover:bg-red-700 transition">
                    Buka Langsung di Tab Baru
                </a>
            </div>
        @else
            <div class="p-10 text-ink/30 font-mono text-xs uppercase tracking-widest font-bold text-center w-full">
                Foto Tidak Tersedia
            </div>
        @endif
    </div>
    
    <div class="w-full bg-cream border-[2px] border-ink p-4 flex flex-col gap-1">
        <div class="flex justify-between items-center">
            <span class="text-[10px] font-bold uppercase tracking-widest text-ink/40">Mahasiswa</span>
            <span class="text-sm font-bold font-mono text-ink">{{ $user->name }}</span>
        </div>
        <div class="flex justify-between items-center">
            <span class="text-[10px] font-bold uppercase tracking-widest text-ink/40">Waktu</span>
            <span class="text-sm font-bold font-mono text-terra">{{ \Carbon\Carbon::parse($jam)->translatedFormat('d F Y, H:i') }}</span>
        </div>
    </div>
</div>
