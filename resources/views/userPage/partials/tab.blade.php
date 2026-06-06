<div class="fixed bottom-0 w-full bg-white border-t border-gray-200 shadow-sm">
    <div class="grid grid-cols-5 h-14">
        <a href="/home" class="flex flex-col items-center justify-center {{ request()->is('home') ? 'text-primary' : 'text-gray-500' }}">
            <div class="w-6 h-6 flex items-center justify-center">
                <i class="ri-dashboard-line ri-lg"></i>
            </div>
            <span class="text-xs mt-0.5">Dashboard</span>
        </a>
        <a href="/presensi" class="flex flex-col items-center justify-center {{ request()->is('presensi') ? 'text-primary' : 'text-gray-500' }}">
            <div class="w-6 h-6 flex items-center justify-center">
                <i class="ri-time-line ri-lg"></i>
            </div>
            <span class="text-xs mt-0.5">Presensi</span>
        </a>
        <a href="/logbook" class="flex flex-col items-center justify-center {{ request()->is('logbook') ? 'text-primary' : 'text-gray-500' }}" id="logbookTab">
            <div class="w-6 h-6 flex items-center justify-center">
                <i class="ri-book-2-line ri-lg"></i>
            </div>
            <span class="text-xs mt-0.5">Logbook</span>
        </a>
        <a href="/agenda" class="flex flex-col items-center justify-center {{ request()->is('agenda') ? 'text-primary' : 'text-gray-500' }}">
            <div class="w-6 h-6 flex items-center justify-center">
                <i class="ri-calendar-event-line ri-lg"></i>
            </div>
            <span class="text-xs mt-0.5">Agenda</span>
        </a>
        <a href="/perizinan" class="flex flex-col items-center justify-center {{ request()->is('perizinan') ? 'text-primary' : 'text-gray-500' }}">
            <div class="w-6 h-6 flex items-center justify-center">
                <i class="ri-file-list-line ri-lg"></i>
            </div>
            <span class="text-xs mt-0.5">Perizinan</span>
        </a>
    </div>
</div>
