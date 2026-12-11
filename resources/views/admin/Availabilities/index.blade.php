<x-admin-layout>
    <div class="max-w-7xl mx-auto mt-8 space-y-10">
        <h1 class="text-2xl font-semibold mb-6">Vendors Availability</h1>

        @php $vendorIndex = 0; @endphp

        @foreach ($vendorCalendars as $vendorName => $calendarData)
        @php $vendorIndex++; @endphp
        <div class="vendor-calendar border rounded-lg shadow bg-white p-5" id="vendor-{{ $vendorIndex }}">
            <h2 class="text-xl font-semibold mb-4 text-blue-700">{{ $vendorName }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Calendar -->
                <div class="relative border rounded-lg shadow p-4 bg-white">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <button class="px-2 py-1 rounded hover:bg-gray-100 prevMonth">◀</button>
                            <button class="px-2 py-1 rounded hover:bg-gray-100 nextMonth">▶</button>
                        </div>
                        <div class="text-lg font-semibold monthLabel"></div>
                    </div>

                    <div class="calendarGrid grid grid-cols-7 gap-1 text-sm select-none">
                        <div class="text-center font-medium">Sun</div>
                        <div class="text-center font-medium">Mon</div>
                        <div class="text-center font-medium">Tue</div>
                        <div class="text-center font-medium">Wed</div>
                        <div class="text-center font-medium">Thu</div>
                        <div class="text-center font-medium">Fri</div>
                        <div class="text-center font-medium">Sat</div>
                    </div>
                </div>

                <!-- Slots -->
                <div class="border rounded-lg shadow p-4 bg-white">
                    <h3 class="text-lg font-semibold mb-3">Slots on Selected Date</h3>
                    <div class="slotList text-sm text-gray-700">
                        <p>Select a highlighted date to view slots.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Store data as JSON -->
        <script type="application/json" id="data-{{ $vendorIndex }}">
            {!! json_encode($calendarData) !!}
        </script>
        @endforeach
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", () => {
        document.querySelectorAll(".vendor-calendar").forEach((vendorDiv, i) => {
            const vendorId = vendorDiv.id.split("-")[1];
            const dataScript = document.getElementById(`data-${vendorId}`);
            const availabilities = JSON.parse(dataScript.textContent);
            const availableDates = Object.keys(availabilities);

            const grid = vendorDiv.querySelector(".calendarGrid");
            const monthLabel = vendorDiv.querySelector(".monthLabel");
            const prevBtn = vendorDiv.querySelector(".prevMonth");
            const nextBtn = vendorDiv.querySelector(".nextMonth");
            const slotList = vendorDiv.querySelector(".slotList");

            let current = new Date();

            function getLocalDateStr(d) {
                return `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
            }

            function renderCalendar() {
                grid.querySelectorAll(".day-cell").forEach(c => c.remove());
                const year = current.getFullYear();
                const month = current.getMonth();
                monthLabel.textContent = current.toLocaleDateString("default", { month: "long", year: "numeric" });

                const firstDay = new Date(year, month, 1);
                const startDay = firstDay.getDay();
                const daysInMonth = new Date(year, month + 1, 0).getDate();

                // Blank spaces for days before 1st
                for (let i = 0; i < startDay; i++) {
                    const cell = document.createElement("div");
                    cell.className = "day-cell muted-day";
                    grid.appendChild(cell);
                }

                // Actual days
                for (let d = 1; d <= daysInMonth; d++) {
                    const dateObj = new Date(year, month, d);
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

                let html = `<h3 class="font-medium mb-2">${dateStr}</h3><div class="flex flex-wrap gap-2">`;
                slots.forEach(slot => {
                    const colorClass = slot.is_active ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-800';
                    html += `<div class="px-3 py-1 rounded text-sm ${colorClass}">
                                ${slot.start_time} - ${slot.end_time}
                             </div>`;
                });
                html += `</div>`;
                slotList.innerHTML = html;
            }

            prevBtn.addEventListener("click", () => { current.setMonth(current.getMonth() - 1); renderCalendar(); });
            nextBtn.addEventListener("click", () => { current.setMonth(current.getMonth() + 1); renderCalendar(); });

            renderCalendar();
        });
    });
    </script>
</x-admin-layout>