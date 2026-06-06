@extends('userPage.layouts.main')
@section('content')
    <style>
        :where([class^="ri-"])::before {
            content: "\f3c2";
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        .calendar-cell {
            transition: all 0.2s ease;
        }

        .calendar-cell:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15);
        }

        .agenda-popup {
            animation: fadeInUp 0.3s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .overlay {
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }
    </style>
    <div class="content-area px-4 py-4">
        <div class="container mx-auto px-4 py-4 sm:py-8 max-w-6xl mt-12">
            <button id="btnCreate" class="bg-primary text-white px-4 py-2 rounded-md hover:bg-primary/90 mb-4">
                <i class="ri-add-line mr-1"></i> Buat Agenda
            </button>
            <!-- Calendar Container -->
            <div class="bg-white rounded-3xl shadow-lg p-4 sm:p-8">
                <!-- Calendar Header -->
                <div class="flex flex-col sm:flex-row items-center justify-between mb-6 sm:mb-8 space-y-4 sm:space-y-0">
                    <div class="flex items-center space-x-4">
                        <button id="prevMonth"
                            class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center bg-gray-100 hover:bg-primary hover:text-white rounded-full transition-colors">
                            <i class="ri-arrow-left-line"></i>
                        </button>
                        <h2 id="currentMonth" class="text-xl sm:text-2xl font-semibold text-gray-800">
                            Januari 2025
                        </h2>
                        <button id="nextMonth"
                            class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center bg-gray-100 hover:bg-primary hover:text-white rounded-full transition-colors">
                            <i class="ri-arrow-right-line"></i>
                        </button>
                    </div>
                    <div class="flex items-center space-x-2 sm:space-x-3">
                        <select id="monthSelect"
                            class="px-2 sm:px-4 py-1.5 sm:py-2 text-sm sm:text-base border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                            <option value="0">Januari</option>
                            <option value="1">Februari</option>
                            <option value="2">Maret</option>
                            <option value="3">April</option>
                            <option value="4">Mei</option>
                            <option value="5">Juni</option>
                            <option value="6">Juli</option>
                            <option value="7">Agustus</option>
                            <option value="8">September</option>
                            <option value="9">Oktober</option>
                            <option value="10">November</option>
                            <option value="11">Desember</option>
                        </select>
                        <select id="yearSelect"
                            class="px-2 sm:px-4 py-1.5 sm:py-2 text-sm sm:text-base border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                            <option value="2023">2023</option>
                            <option value="2024">2024</option>
                            <option value="2025" selected>2025</option>
                            <option value="2026">2026</option>
                            <option value="2027">2027</option>
                        </select>
                    </div>
                </div>
                <!-- Calendar Grid -->
                <div class="grid grid-cols-7 gap-1 sm:gap-2 mb-2 sm:mb-4">
                    <!-- Day Headers -->
                    <div class="text-center py-2 sm:py-4 text-xs sm:text-base font-medium text-gray-600">
                        Sen
                    </div>
                    <div class="text-center py-2 sm:py-4 text-xs sm:text-base font-medium text-gray-600">
                        Sel
                    </div>
                    <div class="text-center py-2 sm:py-4 text-xs sm:text-base font-medium text-gray-600">
                        Rab
                    </div>
                    <div class="text-center py-2 sm:py-4 text-xs sm:text-base font-medium text-gray-600">
                        Kam
                    </div>
                    <div class="text-center py-2 sm:py-4 text-xs sm:text-base font-medium text-gray-600">
                        Jum
                    </div>
                    <div class="text-center py-2 sm:py-4 text-xs sm:text-base font-medium text-gray-600">
                        Sab
                    </div>
                    <div class="text-center py-2 sm:py-4 text-xs sm:text-base font-medium text-gray-600">
                        Min
                    </div>
                </div>
                <!-- Calendar Days -->
                <div id="calendarGrid" class="grid grid-cols-7 gap-1 sm:gap-2">
                    <!-- Calendar cells will be generated by JavaScript -->
                </div>
            </div>
        </div>
        <!-- Agenda Popup -->
        <div id="agendaOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden overlay">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div id="agendaPopup" class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 agenda-popup">
                    <div class="p-4 sm:p-6">
                        <div class="flex items-center justify-between mb-4 sm:mb-6">
                            <h3 id="selectedDate" class="text-lg sm:text-xl font-semibold text-gray-800">
                                15 Januari 2025
                            </h3>
                            <button id="closePopup"
                                class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-full transition-colors">
                                <i class="ri-close-line"></i>
                            </button>
                        </div>
                        <div id="agendaList" class="space-y-4 mb-6">
                            <!-- Sample agenda items -->
                            <div class="flex items-start space-x-3 p-3 bg-blue-50 rounded-lg">
                                <div class="w-2 h-2 bg-primary rounded-full mt-2"></div>
                                <div>
                                    <div class="text-sm text-gray-600"></div>
                                    <div class="font-medium text-gray-800">
                                    </div>
                                    <div class="text-sm text-gray-600">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="agendaModal" class="fixed inset-0 z-50 hidden bg-black/30 flex items-center justify-center">
        <div class="bg-white rounded-md shadow-md w-full max-w-md p-6 relative">
            <button onclick="closeModal()" class="absolute top-2 right-2 text-gray-500 hover:text-red-500">
                <i class="ri-close-line ri-lg"></i>
            </button>
            <h3 class="text-lg font-semibold mb-4" id="modalTitle">Detail Logbook</h3>
            <div id="modalBody">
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
    <script>
        const csrf = `@csrf`;
        const agendaData = @json(collect($agendas)->groupBy(function ($item) {
                return \Carbon\Carbon::parse($item['tanggal'])->format('Y-n-j');
            }));
    </script>

    <script>
        function closeModal() {
            $('#agendaModal').addClass('hidden');
        }

        $('#btnCreate').on('click', function() {
            $('#modalTitle').text('Buat Agenda');
            $('#modalBody').html(`
        <form action="/buat-agenda" method="POST" enctype="multipart/form-data">
            ${csrf}
            <div class="space-y-3 text-sm">
                <div>
                    <label class="font-medium">Nama Agenda</label>
                    <input type="text" name="nama_agenda" class="w-full border p-2 rounded" required>
                </div>
                <div>
                    <label class="font-medium">Tanggal</label>
                    <input type="date" name="tanggal" class="w-full border p-2 rounded" required>
                </div>
                <div>
                    <label class="font-medium">Jam</label>
                    <input type="time" name="jam" class="w-full border p-2 rounded" required>
                </div>
                <div>
                    <label class="font-medium">Deskripsi Agenda</label>
                    <textarea name="deskripsi" rows="3" class="w-full border p-2 rounded" placeholder="Tuliskan deskripsi..."></textarea>
                </div>
                <div class="text-right pt-2">
                    <button type="submit" class="bg-primary text-white px-4 py-2 rounded-md hover:bg-primary/90">
                        Simpan Agenda
                    </button>
                </div>
            </div>
        </form>
    `);

            $('#agendaModal').removeClass('hidden');
        });
    </script>

    <script id="calendar-functionality">
        class Calendar {
            constructor() {
                this.currentDate = new Date();
                this.currentMonth = this.currentDate.getMonth();
                this.currentYear = this.currentDate.getFullYear();
                this.selectedDate = null;
                this.monthNames = [
                    "Januari",
                    "Februari",
                    "Maret",
                    "April",
                    "Mei",
                    "Juni",
                    "Juli",
                    "Agustus",
                    "September",
                    "Oktober",
                    "November",
                    "Desember",
                ];
                this.agendaData = agendaData;
                this.init();
            }
            init() {
                this.bindEvents();
                this.updateCalendar();
            }
            bindEvents() {
                document
                    .getElementById("prevMonth")
                    .addEventListener("click", () => this.previousMonth());
                document
                    .getElementById("nextMonth")
                    .addEventListener("click", () => this.nextMonth());
                document
                    .getElementById("monthSelect")
                    .addEventListener("change", (e) =>
                        this.changeMonth(parseInt(e.target.value)),
                    );
                document
                    .getElementById("yearSelect")
                    .addEventListener("change", (e) =>
                        this.changeYear(parseInt(e.target.value)),
                    );
                document
                    .getElementById("closePopup")
                    .addEventListener("click", () => this.closePopup());
                document.getElementById("agendaOverlay").addEventListener("click", (e) => {
                    if (e.target === document.getElementById("agendaOverlay")) {
                        this.closePopup();
                    }
                });
            }
            updateCalendar() {
                this.updateHeader();
                this.generateCalendarGrid();
            }
            updateHeader() {
                document.getElementById("currentMonth").textContent =
                    `${this.monthNames[this.currentMonth]} ${this.currentYear}`;
                document.getElementById("monthSelect").value = this.currentMonth;
                document.getElementById("yearSelect").value = this.currentYear;
            }
            generateCalendarGrid() {
                const grid = document.getElementById("calendarGrid");
                grid.innerHTML = "";
                const firstDay = new Date(this.currentYear, this.currentMonth, 1);
                const lastDay = new Date(this.currentYear, this.currentMonth + 1, 0);
                const startDate = new Date(firstDay);
                startDate.setDate(
                    startDate.getDate() -
                    (firstDay.getDay() === 0 ? 6 : firstDay.getDay() - 1),
                );
                for (let i = 0; i < 42; i++) {
                    const cellDate = new Date(startDate);
                    cellDate.setDate(startDate.getDate() + i);
                    const cell = this.createCalendarCell(cellDate);
                    grid.appendChild(cell);
                }
            }
            createCalendarCell(date) {
                const cell = document.createElement("div");
                const isCurrentMonth = date.getMonth() === this.currentMonth;
                const isToday = this.isToday(date);
                const hasAgenda = this.hasAgenda(date);
                cell.className = `calendar-cell relative p-2 sm:p-4 h-14 sm:h-20 border border-gray-100 rounded-lg cursor-pointer ${
            isCurrentMonth ? "bg-white hover:bg-blue-50" : "bg-gray-50 text-gray-400"
          } ${isToday ? "ring-2 ring-primary bg-blue-50" : ""}`;
                cell.innerHTML = `
      <div class="font-medium text-sm sm:text-base ${isToday ? "text-primary" : isCurrentMonth ? "text-gray-800" : "text-gray-400"}">${date.getDate()}</div>
      ${hasAgenda ? '<div class="absolute bottom-1 sm:bottom-2 left-1/2 transform -translate-x-1/2 w-1 h-1 bg-primary rounded-full"></div>' : ""}
      `;
                cell.addEventListener("click", () => this.openAgendaPopup(date));
                return cell;
            }
            isToday(date) {
                const today = new Date();
                return date.toDateString() === today.toDateString();
            }
            hasAgenda(date) {
                const key = `${date.getFullYear()}-${date.getMonth() + 1}-${date.getDate()}`;
                return this.agendaData[key] && this.agendaData[key].length > 0;
            }
            openAgendaPopup(date) {
                this.selectedDate = date;
                const key = `${date.getFullYear()}-${date.getMonth() + 1}-${date.getDate()}`;
                const agendas = this.agendaData[key] || [];
                document.getElementById("selectedDate").textContent =
                    `${date.getDate()} ${this.monthNames[date.getMonth()]} ${date.getFullYear()}`;
                const agendaList = document.getElementById("agendaList");
                if (agendas.length > 0) {
                    agendaList.innerHTML = agendas
                        .map(
                            (agenda, index) => `
      <div class="flex items-start space-x-3 p-3 bg-${this.getAgendaColor(index)}-50 rounded-lg">
      <div class="w-2 h-2 bg-${this.getAgendaColor(index)}-500 rounded-full mt-2"></div>
      <div>
      <div class="text-sm text-gray-600">${agenda.nama_agenda}</div>
      <div class="font-medium text-gray-800">${agenda.tanggal} • ${agenda.jam}</div>
      <div class="text-sm text-gray-600">${agenda.deskripsi}</div>
        <div class="text-sm text-gray-600 mt-2">
            <form action="/hapus-agenda/${agenda.id}" method="POST" class="inline">
            ${csrf}
            <button type="submit" class="text-red-500 hover:text-red-700">
                <i class="ri-delete-bin-line"></i> Hapus
            </button>
            </form>
        </div>
      </div>
      </div>
      `,
                        )
                        .join("");
                } else {
                    agendaList.innerHTML = `
      <div class="text-center py-8 text-gray-500">
      <i class="ri-calendar-line text-3xl mb-2"></i>
      <p>Tidak ada agenda untuk hari ini</p>
      </div>
      `;
                }
                document.getElementById("agendaOverlay").classList.remove("hidden");
            }
            getAgendaColor(index) {
                const colors = ["blue", "green", "purple", "orange", "pink"];
                return colors[index % colors.length];
            }
            closePopup() {
                document.getElementById("agendaOverlay").classList.add("hidden");
            }
            previousMonth() {
                this.currentMonth--;
                if (this.currentMonth < 0) {
                    this.currentMonth = 11;
                    this.currentYear--;
                }
                this.updateCalendar();
            }
            nextMonth() {
                this.currentMonth++;
                if (this.currentMonth > 11) {
                    this.currentMonth = 0;
                    this.currentYear++;
                }
                this.updateCalendar();
            }
            changeMonth(month) {
                this.currentMonth = month;
                this.updateCalendar();
            }
            changeYear(year) {
                this.currentYear = year;
                this.updateCalendar();
            }
        }
        document.addEventListener("DOMContentLoaded", () => {
            new Calendar();
        });
    </script>
@endsection
