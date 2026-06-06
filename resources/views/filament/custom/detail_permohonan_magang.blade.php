<div class="space-y-6 text-sm">
    {{-- Header identitas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Nama Lengkap</p>
            <p class="font-semibold text-gray-900 dark:text-white">{{ $record->nama }}</p>
        </div>
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Status</p>
            <span @class([
                'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold',
                'bg-yellow-100 text-yellow-800' => $record->status === 'Pending',
                'bg-green-100 text-green-800'   => $record->status === 'Approved',
                'bg-red-100 text-red-800'        => $record->status === 'Rejected',
            ])>{{ $record->status }}</span>
        </div>

        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Universitas / Institusi</p>
            <p class="text-gray-900 dark:text-white">{{ $record->asal_universitas }}</p>
        </div>
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Program Studi</p>
            <p class="text-gray-900 dark:text-white">{{ $record->program_studi }}</p>
        </div>
    </div>

    <hr class="border-gray-200 dark:border-gray-700">

    {{-- Kontak --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">No. WhatsApp</p>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $record->no_whatsapp) }}"
               target="_blank"
               class="text-green-600 hover:underline font-medium flex items-center gap-1">
                <x-heroicon-o-phone class="w-4 h-4" />
                {{ $record->no_whatsapp }}
            </a>
        </div>
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Email</p>
            <a href="mailto:{{ $record->email }}"
               class="text-blue-600 hover:underline font-medium flex items-center gap-1">
                <x-heroicon-o-envelope class="w-4 h-4" />
                {{ $record->email }}
            </a>
        </div>
    </div>

    <hr class="border-gray-200 dark:border-gray-700">

    {{-- Periode --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Rencana Mulai</p>
            <p class="font-semibold text-gray-900 dark:text-white">
                {{ $record->tanggal_mulai ? $record->tanggal_mulai->translatedFormat('d F Y') : '-' }}
            </p>
        </div>
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Rencana Selesai</p>
            <p class="font-semibold text-gray-900 dark:text-white">
                {{ $record->tanggal_selesai ? $record->tanggal_selesai->translatedFormat('d F Y') : '-' }}
            </p>
        </div>
    </div>

    <hr class="border-gray-200 dark:border-gray-700">

    {{-- Dokumen --}}
    <div class="space-y-3">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Dokumen Lampiran</p>

        <a href="{{ $record->link_cv }}" target="_blank"
           class="flex items-center gap-2 px-4 py-3 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 hover:bg-blue-100 transition font-medium text-sm">
            <x-heroicon-o-document-text class="w-5 h-5 shrink-0" />
            <span class="truncate">CV / Portofolio</span>
            <x-heroicon-o-arrow-top-right-on-square class="w-4 h-4 ml-auto shrink-0" />
        </a>

        <a href="{{ $record->link_proposal }}" target="_blank"
           class="flex items-center gap-2 px-4 py-3 rounded-lg bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 hover:bg-amber-100 transition font-medium text-sm">
            <x-heroicon-o-briefcase class="w-5 h-5 shrink-0" />
            <span class="truncate">Proposal Magang</span>
            <x-heroicon-o-arrow-top-right-on-square class="w-4 h-4 ml-auto shrink-0" />
        </a>
    </div>

    {{-- Timestamp --}}
    <p class="text-xs text-gray-400 text-right">
        Didaftarkan: {{ $record->created_at->translatedFormat('d F Y, H:i') }} WIB
    </p>
</div>
