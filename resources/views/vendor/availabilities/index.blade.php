<x-vendor-layout>
    <script>
        const existingAvailabilities = @json($availabilitiesByDate);
        const existingDates = Object.keys(existingAvailabilities);
    </script>

    <x-slot name="header">
        <h2 class="text-xl font-semibold">My Availability</h2>
    </x-slot>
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

        /* .day-cell.bg-blue-100 {
            position: relative;
        }

        #existingSlots {
            min-height: 40px;
            transition: opacity .15s ease;
        } */

        #slotTooltip {
            min-width: 160px;
            max-width: 240px;
            line-height: 1.4;
            transition: opacity .15s ease, transform .15s ease;
        }

        #slotTooltip.show {
            display: block;
            opacity: 1;
            transform: translateY(-6px);
        }

        .past-available-day {
            background: #fef3c7;        /* amber-100 */
            color: #92400e;             /* amber-800 */
            font-weight: 600;
        }

        .past-available-day:hover {
            background: #fde68a;        /* amber-200 */
        }
    </style>

    <div class="py-4 space-y-6">
        {{-- Flash messages --}}
        @if (session('success'))
            <div class="p-3 bg-green-100 text-green-700 rounded">
                {!! nl2br(e(session('success'))) !!}
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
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

        <!-- <div class="row">
            <div class="col-md-6"> -->
                {{-- Add Slot Form --}}
                <form method="POST" action="{{ route('vendor.availabilities.store') }}" class="space-y-4">
                    @csrf
                    <div class="md:col-span-2">
                        <label for="date_range" class="block text-sm font-medium text-gray-700 mb-1">
                            Select Date(s) & Time Range
                        </label>

                    <div class="row">
                        <!-- Container ensures calendar sits just below date input -->
                        <div class="relative max-w-xl">
                            <!-- Row: Date + Start + End Time -->
                            <div class="flex flex-wrap gap-3 items-start">
                                <!-- Date Input -->
                                <div class="flex-1 min-w-[220px]">
                                    <input type="text" id="date_range" name="date_range"
                                        placeholder="Select date(s) from below"
                                        class="w-full border border-gray-300 rounded-md shadow-sm px-3 py-2"
                                        required readonly>
                                </div>

                                <!-- Session Selector -->
                                <div class="w-48">
                                    <select id="session_type" name="session_type"
                                        class="w-full border border-gray-300 rounded-md shadow-sm px-3 py-2" required>
                                        <option value="">Select Session</option>
                                        <option value="morning">Morning Session</option>
                                        <option value="evening">Evening Session</option>
                                    </select>
                                </div>

                                <!-- Start Time (read-only) -->
                                <div class="w-36">
                                    <input type="time" id="start_time" name="start_time"
                                        class="w-full border border-gray-300 rounded-md shadow-sm px-3 py-2 bg-gray-100"
                                        readonly required>
                                </div>

                                <!-- End Time (read-only) -->
                                <div class="w-36">
                                    <input type="time" id="end_time" name="end_time"
                                        class="w-full border border-gray-300 rounded-md shadow-sm px-3 py-2 bg-gray-100"
                                        readonly required>
                                </div>
                        </div>

                        
                        <div class="col-md-12">
                            <!-- 📅 Calendar pane: always visible below input -->
                            <div id="calendarPane"
                                    class="absolute left-0 w-full border border-gray-200 rounded-lg shadow p-4 bg-white mt-2 z-20">
                                <div class="flex items-center justify-between mb-3">
                                    <div>
                                    <button type="button" id="prevMonth" class="px-2 py-1 rounded hover:bg-gray-100">◀</button>
                                    <button type="button" id="nextMonth" class="px-2 py-1 rounded hover:bg-gray-100">▶</button>
                                    </div>
                                    <div class="text-lg font-semibold" id="monthLabel"></div>
                                    <div class="text-sm text-gray-500" id="selectedCount">0 selected</div>
                                </div>

                                <div class="flex items-center gap-2 mb-3">
                                    <label class="inline-flex items-center space-x-2 text-sm">
                                    <input id="multiToggle" type="checkbox" class="rounded border-gray-300" />
                                    <span>Multi-select</span>
                                    </label>
                                    <button type="button" id="todayBtn" class="ml-auto text-sm px-2 py-1 rounded hover:bg-gray-100">Start</button>
                                    <button type="button" id="clearBtn" class="text-sm px-2 py-1 rounded hover:bg-gray-100">Clear</button>
                                </div>

                                <div id="calendarGrid" class="grid grid-cols-7 gap-1 text-sm select-none">
                                    <div class="text-center font-medium">Sun</div>
                                    <div class="text-center font-medium">Mon</div>
                                    <div class="text-center font-medium">Tue</div>
                                    <div class="text-center font-medium">Wed</div>
                                    <div class="text-center font-medium">Thu</div>
                                    <div class="text-center font-medium">Fri</div>
                                    <div class="text-center font-medium">Sat</div>
                                    <!-- Day cells injected by JS -->
                                </div>

                                <!-- <div class="mt-3 flex gap-2">
                                    <button id="applyBtn" type="button" class="flex-1 bg-blue-600 text-white px-3 py-2 rounded hover:opacity-90">Apply</button>
                                    !--<button id="closeBtn" type="button" class="px-3 py-2 rounded border hover:bg-gray-50">Close</button>--
                                </div> -->
                                </div>
                            </div>

                            <p class="text-xs text-gray-500 mt-1">
                                Select your date(s) and time range.
                            </p>
                        </div>
                        <div class="col-md-6">
                            <!-- <div id="existingSlots" class="mt-3  bg-white p-4 rounded-md shadow text-sm text-gray-700"></div> -->
                        </div>
                    </div>
                </div>

                    
                    <!--<div class="md:col-span-2">
                        <input type="text" id="date_range" name="date_range"
                            placeholder="Select date range"
                            class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <input type="time" name="start_time" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <input type="time" name="end_time" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                </div>-->
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 mt-3">
                    + Add Slot(s)
                </button>
            </form>
            

        {{-- Scheduled Slots --}}
        <div class="bg-white p-4 rounded-md shadow">
            <h5 class="font-semibold mb-3">Scheduled Slots</h5>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b">
                        <th class="py-2">Start Date</th>
                        <th class="py-2">End Date</th>
                        <th class="py-2">Start</th>
                        <th class="py-2">End</th>
                        <th class="py-2 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($availabilities as $availability)
                        <tr class="border-b">
                            <!-- <td class="py-2">
                                {{-- \Carbon\Carbon::create()->startOfWeek()->addDays($availability->day_of_week)->format('l') --}}
                            </td> -->
                            <td class="py-2">{{ $availability->start_date }}</td>
                            <td class="py-2">{{ $availability->end_date }}</td>
                            <td class="py-2">{{ $availability->start_time }}</td>
                            <td class="py-2">{{ $availability->end_time }}</td>
                            <td class="py-2 text-right">
                                <!-- <a href="{{-- route('vendor.availabilities.edit', $availability) --}}" class="btn btn-sm btn-warning">Edit</a> -->
                                <form action="{{ route('vendor.availabilities.destroy', $availability) }}" method="POST" onsubmit="return confirm('Remove this slot?');" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hover:underline text-sm">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-3 text-gray-600 text-center">
                                No availability slots scheduled yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <script>
        const sessionSelect = document.getElementById("session_type");
        const startTimeInput = document.getElementById("start_time");
        const endTimeInput = document.getElementById("end_time");

        sessionSelect.addEventListener("change", () => {

            if (sessionSelect.value === "morning") {
                startTimeInput.value = "06:00";
                endTimeInput.value = "18:00";
            }

            if (sessionSelect.value === "evening") {
                startTimeInput.value = "18:00";
                endTimeInput.value = "23:59";
            }

            if (!sessionSelect.value) {
                startTimeInput.value = "";
                endTimeInput.value = "";
            }
        });
    </script>
    <script>
    document.addEventListener("DOMContentLoaded", () => {
    const calendar = document.getElementById("calendarPane");
    const input = document.getElementById("date_range");
    const closeBtn = document.getElementById("closeBtn");
    // const applyBtn = document.getElementById("applyBtn");
    const monthLabel = document.getElementById("monthLabel");
    const grid = document.getElementById("calendarGrid");
    const prevBtn = document.getElementById("prevMonth");
    const nextBtn = document.getElementById("nextMonth");
    const clearBtn = document.getElementById("clearBtn");
    const todayBtn = document.getElementById("todayBtn");
    const multiToggle = document.getElementById("multiToggle");
    const selectedCount = document.getElementById("selectedCount");
    
    const bookingStartDate = new Date();
    // bookingStartDate.setDate(bookingStartDate.getDate() + 5);
    bookingStartDate.setDate(bookingStartDate.getDate());
    bookingStartDate.setHours(0, 0, 0, 0);

    let current = new Date(bookingStartDate);
    // current.setDate(current.getDate() + 5);
    // current.setHours(0,0,0,0);
    let selectedDates = [];
    let multiSelect = false;
    // const today = new Date();
    // today.setHours(0, 0, 0, 0);

    const tooltip = document.getElementById("slotTooltip");

    function showTooltip(dateStr, event) {
        const slots = existingAvailabilities[dateStr];
        if (!slots || slots.length === 0) return;

        let html = `<div class="font-medium mb-1">${dateStr}</div>`;
        html += `<div class="space-y-1">`;

        slots.forEach(slot => {
            html += `
                <div class="px-2 py-1 rounded bg-gray-100 text-xs">
                    ${slot.start_time} – ${slot.end_time}
                </div>`;
        });

        html += `</div>`;

        tooltip.innerHTML = html;

        const offset = 12;
        tooltip.style.left = `${event.clientX + offset}px`;
        tooltip.style.top  = `${event.clientY + offset}px`;

        tooltip.classList.add("show");
        tooltip.classList.remove("hidden");
    }

    function hideTooltip() {
        tooltip.classList.remove("show");
        tooltip.classList.add("hidden");
    }

    const vw = window.innerWidth;
    const vh = window.innerHeight;

    tooltip.style.left = Math.min(event.clientX + 12, vw - tooltip.offsetWidth - 8) + "px";
    tooltip.style.top  = Math.min(event.clientY + 12, vh - tooltip.offsetHeight - 8) + "px";

    /* function showExistingSlots(dateStr) {
        const slots = existingAvailabilities[dateStr];
        const box = document.getElementById("existingSlots");

        if (!slots || slots.length === 0) {
            box.innerHTML = `<p class="text-gray-500">No slots on ${dateStr}</p>`;
            return;
        }

        let html = `<h4 class="font-medium mb-1">Existing Slots (${dateStr})</h4>`;
        html += `<div class="space-y-1">`;

        slots.forEach(slot => {
            html += `
                <div class="px-2 py-1 rounded bg-gray-100">
                    ${slot.start_time} – ${slot.end_time}
                </div>`;
        });

        html += `</div>`;
        box.innerHTML = html;
    }
    function clearExistingSlots() {
        document.getElementById("existingSlots").innerHTML = "";
    } */

    function renderCalendar() {
        grid.querySelectorAll(".day-cell").forEach(c => c.remove());
        const year = current.getFullYear();
        const month = current.getMonth();
        monthLabel.textContent = current.toLocaleDateString("default", { month: "long", year: "numeric" });
        const firstDay = new Date(year, month, 1);
        const startDay = firstDay.getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        for (let i = 0; i < startDay; i++) {
        const cell = document.createElement("div");
        cell.className = "day-cell muted-day";
        grid.appendChild(cell);
        }

        for (let d = 1; d <= daysInMonth; d++) {
            const dateObj = new Date(year, month, d);
            dateObj.setHours(0, 0, 0, 0); // normalize
            const dateStr = dateObj.getFullYear() + '-' +
                            String(dateObj.getMonth() + 1).padStart(2, '0') + '-' +
                            String(dateObj.getDate()).padStart(2, '0');//dateObj.toISOString().split("T")[0];
            const cell = document.createElement("div");
            cell.textContent = d;
            cell.className = "day-cell";

            // ✅ Fix: compare normalized local date
            //if (dateObj.getTime() < today.getTime()) {
            /* if (dateObj.getTime() < bookingStartDate.getTime()) {
                cell.classList.add("disabled-day");
            } */

            /* if (existingDates.includes(dateStr)) {
                cell.classList.add("bg-blue-100", "text-blue-700", "font-semibold");
            } */

            /* if (selectedDates.includes(dateStr)) {
                cell.classList.add("selected-day");
            } */

            const isPast = dateObj.getTime() < bookingStartDate.getTime();
            const hasAvailability = existingDates.includes(dateStr);

            // ❌ Disable ONLY if past AND no availability
            if (isPast && !hasAvailability) {
                cell.classList.add("disabled-day");
            }

            // 🟨 Past date WITH availability
            if (isPast && hasAvailability) {
                cell.classList.add("past-available-day");
            }

            // 🟦 Today / future WITH availability
            if (!isPast && hasAvailability) {
                cell.classList.add("bg-blue-100", "text-blue-700", "font-semibold");
            }

            if (selectedDates.includes(dateStr)) cell.classList.add("selected-day");

            // 🟦 Hover → show slots
            if (existingDates.includes(dateStr)) {
                /* cell.addEventListener("mouseenter", () => showExistingSlots(dateStr));
                cell.addEventListener("mouseleave", clearExistingSlots); */
                cell.addEventListener("mouseenter", (e) => {
                    showTooltip(dateStr, e);
                });

                cell.addEventListener("mousemove", (e) => {
                    showTooltip(dateStr, e);
                });

                cell.addEventListener("mouseleave", hideTooltip);
            }

            cell.addEventListener("click", () => {
                if (cell.classList.contains("disabled-day")) return;
                
                // Optional: block adding new slots to past dates
                if (dateObj.getTime() < bookingStartDate.getTime()) {
                    alert("You cannot add new slots to past dates.");
                    return;
                }

                // 🔵 SHOW EXISTING SLOTS (if any)
                /* if (existingDates.includes(dateStr)) {
                    showExistingSlots(dateStr);
                } */
                
                // 🔥 Selection logic
                if (multiSelect) {
                    if (selectedDates.includes(dateStr))
                        selectedDates = selectedDates.filter(d => d !== dateStr);
                    else selectedDates.push(dateStr);
                } else {
                    selectedDates = [dateStr];
                }
                selectedCount.textContent = `${selectedDates.length} selected`;
                // 🔥 Auto update input immediately
                input.value = selectedDates.join(", ");

                renderCalendar();
            });

            grid.appendChild(cell);
        }
    }

    input.addEventListener("focus", () => calendar.classList.remove("hidden"));
    //closeBtn.addEventListener("click", () => calendar.classList.add("hidden"));

    prevBtn.addEventListener("click", () => { current.setMonth(current.getMonth() - 1); renderCalendar(); });
    nextBtn.addEventListener("click", () => { current.setMonth(current.getMonth() + 1); renderCalendar(); });

    /* applyBtn.addEventListener("click", () => {
        if (selectedDates.length === 0) {
            alert("Please select at least one date before applying.");
            return;
        }

        // Optional: filter out past dates for safety
        selectedDates = selectedDates.filter(d => new Date(d) >= bookingStartDate);

        input.value = selectedDates.join(", ");
        //calendar.classList.add("hidden");
    }); */

    /* clearBtn.addEventListener("click", () => {
        selectedDates = [];
        selectedCount.textContent = "0 selected";
        renderCalendar();
    }); */

    clearBtn.addEventListener("click", () => {
        selectedDates = [];
        selectedCount.textContent = "0 selected";
        input.value = ""; // 🔥 clear input
        renderCalendar();
    });

    todayBtn.addEventListener("click", () => {
        current = new Date(bookingStartDate);
        renderCalendar();
    });

    multiToggle.addEventListener("change", e => {
        multiSelect = e.target.checked;
        if (!multiSelect && selectedDates.length > 1) {
        selectedDates = [selectedDates[selectedDates.length - 1]];
        }
        renderCalendar();
    });

    renderCalendar();
    });
    </script>

    <!-- <script>
        function showExistingSlots(dateStr) {
            const slots = existingAvailabilities[dateStr];
            const box = document.getElementById("existingSlots");

            if (!slots) {
                box.innerHTML = "";
                return;
            }

            let html = `<h4 class="font-medium mb-1">Existing Slots (${dateStr})</h4>`;
            html += `<div class="space-y-1">`;

            slots.forEach(slot => {
                html += `<div class="px-2 py-1 rounded bg-gray-100">
                    ${slot.start_time} – ${slot.end_time}
                </div>`;
            });

            html += `</div>`;
            box.innerHTML = html;
        }
        if (existingDates.includes(dateStr)) {
            cell.addEventListener("click", () => showExistingSlots(dateStr));
        }
    </script> -->
    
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
    <div id="slotTooltip"
        class="fixed z-50 hidden bg-white border border-gray-200 shadow-lg rounded-md p-3 text-sm text-gray-700 pointer-events-none">
    </div>
</x-vendor-layout>