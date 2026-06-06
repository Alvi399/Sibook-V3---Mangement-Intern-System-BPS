<nav class="bg-white shadow-sm fixed top-0 w-full z-10">
    <div class="flex items-center justify-between px-4 h-14">
        <div class="flex items-center">
            <img src="{{ asset('images/sibooklogo.png') }}" alt="SiBook Logo" width="100" class="logo-img">
        </div>
        <div class="flex items-center space-x-3">
            @php
                $user = Auth::user();
                $initials = collect(explode(' ', $user->name))
                    ->map(fn($n) => strtoupper(substr($n, 0, 1)))
                    ->take(2)
                    ->implode('');
            @endphp
            <div class="relative">
                <button id="userMenuBtn"
                    class="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white text-sm font-medium focus:outline-none">
                    {{ $initials }}
                </button>
                <div id="userDropdown"
                    class="hidden absolute right-0 mt-2 w-40 bg-white rounded-lg shadow-lg py-2 z-20">
                    <a href="/profile"
                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center gap-2">
                        <i class="ri-user-3-line ri-lg text-primary"></i>
                        Profile
                    </a>
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit"
                            class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"><i
                                class="ri-logout-box-line ri-lg text-primary"></i> Logout</button>
                    </form>
                </div>
            </div>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const btn = document.getElementById('userMenuBtn');
                    const dropdown = document.getElementById('userDropdown');
                    btn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        dropdown.classList.toggle('hidden');
                    });
                    document.addEventListener('click', function() {
                        dropdown.classList.add('hidden');
                    });
                });
            </script>
        </div>
    </div>
</nav>
