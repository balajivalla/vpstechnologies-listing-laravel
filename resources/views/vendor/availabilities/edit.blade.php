<x-vendor-layout>
    <!--<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">-->
    <!-- Minimal fallback CSS if Tailwind not present -->
    <style>
        #calendarPane {
        position: relative; /* stays in layout below the input */
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        }

        .selected-day {
        background: #2563eb;
        color: white;
        border-radius: 6px;
        }
        .day-cell {
        cursor: pointer;
        padding: 6px 0;
        border-radius: 6px;
        text-align: center;
        }
        .day-cell:hover { background: rgba(0, 0, 0, 0.04); }
        .muted-day { color: #9aa0a6; }
        .disabled-day { color: #ccc; pointer-events: none; }
    </style>
    <div class="container">
        <h2>Edit Availability</h2>
        {{-- Flash messages --}}
        @if (session('success'))
            <div class="p-3 bg-green-100 text-green-700 rounded">
                {!! nl2br(e(session('success'))) !!}
            </div>
        @endif
        @if ($errors->has('date_range'))
            <div class="alert alert-danger">
                {!! nl2br(e($errors->first('date_range'))) !!}
            </div>
        @endif
        @if ($errors->has('availability'))
            <div class="alert alert-danger">
                {!! nl2br(e($errors->first('availability'))) !!}
            </div>
        @endif

        <form method="POST" action="{{ route('vendor.availabilities.update', $availability) }}">
            @csrf
            @method('PUT')

            <div class="mb-3 relative">
                <label for="date_range" class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                <input type="text" id="date_range" name="date_range"
                    placeholder="Select date"
                    class="form-control w-full border rounded-md px-3 py-2"
                    value="{{ old('date_range', $availability->start_date) }}"
                    readonly>
                @error('date_range') 
                    <div class="text-danger mt-1">{{ $message }}</div> 
                @enderror

                <!-- Calendar Pane: always visible below input -->
                <div id="calendarPane"
                    class="absolute left-0 w-full border border-gray-200 rounded-lg shadow p-4 bg-white mt-2 z-50">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <button id="prevMonth" class="px-2 py-1 rounded hover:bg-gray-100">◀</button>
                            <button id="nextMonth" class="px-2 py-1 rounded hover:bg-gray-100">▶</button>
                        </div>
                        <div class="text-lg font-semibold" id="monthLabel"></div>
                        <div class="text-sm text-gray-500" id="selectedCount">1 selected</div>
                    </div>

                    <div id="calendarGrid" class="grid grid-cols-7 gap-1 text-sm select-none">
                        <div class="text-center font-medium">Sun</div>
                        <div class="text-center font-medium">Mon</div>
                        <div class="text-center font-medium">Tue</div>
                        <div class="text-center font-medium">Wed</div>
                        <div class="text-center font-medium">Thu</div>
                        <div class="text-center font-medium">Fri</div>
                        <div class="text-center font-medium">Sat</div>
                        <!-- JS will render days -->
                    </div>

                    <div class="mt-3 flex gap-2">
                        <button id="applyBtn" type="button" class="flex-1 bg-blue-600 text-white px-3 py-2 rounded hover:opacity-90">Apply</button>
                        <button id="clearBtn" type="button" class="px-3 py-2 rounded border hover:bg-gray-50">Clear</button>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label>Start Time</label>
                <input type="time" name="start_time" class="form-control"
                    value="{{ old('start_time', \Carbon\Carbon::parse($availability->start_time)->format('H:i')) }}">
                @error('start_time') 
                    <div class="text-danger">{{ $message }}</div> 
                @enderror
            </div>

            <div class="mb-3">
                <label>End Time</label>
                <input type="time" name="end_time" class="form-control"
                    value="{{ old('end_time', \Carbon\Carbon::parse($availability->end_time)->format('H:i')) }}">
                @error('end_time') 
                    <div class="text-danger">{{ $message }}</div> 
                @enderror
            </div>

            @error('availability') 
                <!--<div class="text-danger">{{ $message }}</div>-->
            @enderror

            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('vendor.availabilities.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
        const input = document.getElementById("date_range");
        const grid = document.getElementById("calendarGrid");
        const monthLabel = document.getElementById("monthLabel");
        const prevBtn = document.getElementById("prevMonth");
        const nextBtn = document.getElementById("nextMonth");
        const applyBtn = document.getElementById("applyBtn");
        const clearBtn = document.getElementById("clearBtn");

        let current = new Date();
        let selectedDate = input.value ? new Date(input.value) : null;
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        function getLocalDateStr(d) {
            return d.getFullYear() + '-' +
                String(d.getMonth() + 1).padStart(2, '0') + '-' +
                String(d.getDate()).padStart(2, '0');
        }

        function renderCalendar() {
            grid.querySelectorAll(".day-cell").forEach(c => c.remove());
            const year = current.getFullYear();
            const month = current.getMonth();
            monthLabel.textContent = current.toLocaleDateString("default", { month: "long", year: "numeric" });

            const firstDay = new Date(year, month, 1);
            const startDay = firstDay.getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();

            // Empty cells before first day
            for (let i = 0; i < startDay; i++) {
                const emptyCell = document.createElement("div");
                emptyCell.className = "day-cell muted-day";
                grid.appendChild(emptyCell);
            }

            // Days
            for (let d = 1; d <= daysInMonth; d++) {
                const dateObj = new Date(year, month, d);
                dateObj.setHours(0, 0, 0, 0);
                const dateStr = getLocalDateStr(dateObj);

                const cell = document.createElement("div");
                cell.textContent = d;
                cell.className = "day-cell";

                if (dateObj < today) cell.classList.add("disabled-day");

                if (selectedDate && getLocalDateStr(selectedDate) === dateStr) {
                    cell.classList.add("selected-day");
                }

                cell.addEventListener("click", () => {
                    if (cell.classList.contains("disabled-day")) return;
                    selectedDate = dateObj;
                    renderCalendar();
                });

                grid.appendChild(cell);
            }
        }

        prevBtn.addEventListener("click", () => { current.setMonth(current.getMonth() - 1); renderCalendar(); });
        nextBtn.addEventListener("click", () => { current.setMonth(current.getMonth() + 1); renderCalendar(); });

        applyBtn.addEventListener("click", () => {
            if (!selectedDate) {
                alert("Please select a date before applying.");
                return;
            }
            const dateStr = getLocalDateStr(selectedDate);
            // For single date, repeat the same date in "start to end" format
            input.value = `${dateStr}`;
            //input.value = getLocalDateStr(selectedDate);
        });

        clearBtn.addEventListener("click", () => {
            selectedDate = null;
            input.value = '';
            renderCalendar();
        });

        renderCalendar();
    });
    </script>

    <!--<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        flatpickr("#date_range", {
            mode: "range",           // allows selecting from → to
            dateFormat: "Y-m-d",
            showMonths: 2,           // show 2 months side by side
            minDate: "today",        // optional, disable past dates
        });
    });
    </script>-->
</x-vendor-layout>