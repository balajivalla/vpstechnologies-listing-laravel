<x-vendor-layout>
    <style>
        .selected-day { background: #2563eb; color: white; border-radius: 6px; }
        .day-cell { cursor: pointer; padding: 6px 0; border-radius: 6px; text-align:center; }
        .day-cell:hover { background: rgba(0,0,0,0.04); }
        .muted-day { color: #9aa0a6; }
        .disabled-day { color: #ccc; pointer-events: none; }
    </style>
    <div class="max-w-5xl mx-auto mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Calendar Section -->
        <div class="relative border rounded-lg shadow p-4 bg-white">
            <h2 class="text-lg font-semibold mb-3">Your Availability Calendar</h2>
            
            <div class="flex items-center justify-between mb-3">
                <div>
                    <button id="prevMonth" class="px-2 py-1 rounded hover:bg-gray-100">◀</button>
                    <button id="nextMonth" class="px-2 py-1 rounded hover:bg-gray-100">▶</button>
                </div>
                <div class="text-lg font-semibold" id="monthLabel"></div>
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
        </div>

        <!-- Slot Display Section -->
        <div class="border rounded-lg shadow p-4 bg-white">
            <h2 class="text-lg font-semibold mb-3">Slots on Selected Date</h2>
            <div id="slotList" class="space-y-2 text-sm text-gray-700">
                <p>Select a highlighted date to view slots.</p>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const grid = document.getElementById("calendarGrid");
        const monthLabel = document.getElementById("monthLabel");
        const prevBtn = document.getElementById("prevMonth");
        const nextBtn = document.getElementById("nextMonth");
        const slotList = document.getElementById("slotList");

        const availabilities = @json($availabilitiesByDate);
        const availableDates = Object.keys(availabilities);

        let current = new Date();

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
                cell.className = "day-cell text-center py-1 rounded cursor-pointer";

                if (availableDates.includes(dateStr)) {
                    cell.classList.add("bg-blue-100", "hover:bg-blue-200", "text-blue-700", "font-semibold");
                    cell.addEventListener("click", () => showSlots(dateStr));
                } else {
                    cell.classList.add("text-gray-400", "bg-gray-50", "cursor-not-allowed");
                }

                grid.appendChild(cell);
            }
        }

        function showSlots(dateStr) {
            const slots = availabilities[dateStr];
            if (!slots || slots.length === 0) {
                slotList.innerHTML = `<p>No slots available on ${dateStr}</p>`;
                return;
            }

            let html = `<h3 class="font-medium mb-2">${dateStr}</h3>`;
            html += `<div class="space-y-2">`;
            slots.forEach(slot => {
                const colorClass = slot.is_active ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-800';
                html += `<div class="p-2 rounded ${colorClass}">${slot.start_time} - ${slot.end_time}</div>`;
            });
            html += `</div>`;
            slotList.innerHTML = html;
        }

        prevBtn.addEventListener("click", () => { current.setMonth(current.getMonth() - 1); renderCalendar(); });
        nextBtn.addEventListener("click", () => { current.setMonth(current.getMonth() + 1); renderCalendar(); });

        renderCalendar();
    });
    </script>
</x-vendor-layout>