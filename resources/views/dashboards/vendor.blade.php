<x-vendor-layout>
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
<style>
    /* Disabled dates */
    .fc-disabled-date {
        opacity: 0.35;
        pointer-events: none;
    }

    /* Booking date blue highlight */
    .fc-booked-date {
        background-color: rgba(47,107,255,0.15) !important;
        border-radius: 6px;
    }

    /* Hover effect */
    .fc-booked-date:hover {
        background-color: rgba(70, 236, 128, 0.25) !important;
    }

    /* Booking count badge */
    .booking-count-badge {
        background: #dc3545;
        color: #fff;
        font-size: 10px;
        padding: 2px 5px;
        border-radius: 10px;
        margin-left: 4px;
        vertical-align: middle;
    }


    .fc-selected-date {
        background-color: #d1fae5 !important; /* light green */
        border-radius: 8px;
    }

    .fc-selected-date:hover {
        background-color: #d1fae5 !important; /* light green */
        border-radius: 8px;
    }

    .fc-selected-date .fc-daygrid-day-number {
        color: #065f46;
        font-weight: 700;
    }



    /* Selected slot (light green) */
    .slot-selected {
        background-color: #d1fae5 !important; /* light green */
        border-color: #22c55e !important;
        color: #065f46 !important;
        font-weight: 600;
    }

    /* Hover stays soft */
    .slot-selected:hover {
        background-color: #bbf7d0 !important;
    }
</style>

<!-- Roopesh Krishna 07-Dec-2025 start --> 
<style>
    .vendor_dashboard_tag {
        border: 2px solid rgba(0, 0, 0, .1);
    }
    .bg-alice-50{background-color: aliceblue;}
    #bookingCalendar .fc-daygrid-body, #bookingCalendar .fc-scrollgrid-sync-table, #bookingCalendar .fc-col-header {width: 100% !important;}

</style>
<!-- Roopesh Krishna 07-Dec-2025 start --> 
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold">Hello {{ auth()->user()->name }}!</h1>
        <p class="text-sm text-gray-500">Home › Dashboard</p>
    </div>

    {{-- Stats Cards --}}
    <!-- <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

        <div class="bg-green-50 p-6 rounded shadow">
            <p class="text-3xl font-bold text-green-600">{{ $activeListings }}</p>
            <p class="text-sm text-green-700">Active Listings</p>
        </div>

        <div class="bg-gray-50 p-6 rounded shadow">
            <p class="text-3xl font-bold">{{ $totalViews }}</p>
            <p class="text-sm text-gray-600">Total Views</p>
        </div>

        <div class="bg-yellow-50 p-6 rounded shadow">
            <p class="text-3xl font-bold text-yellow-600">{{ $totalReviews }}</p>
            <p class="text-sm text-yellow-700">Total Reviews</p>
        </div>

        <div class="bg-red-50 p-6 rounded shadow">
            <p class="text-3xl font-bold text-red-600">{{ $bookmarked }}</p>
            <p class="text-sm text-red-700">Times Bookmarked</p>
        </div>

    </div> -->

    <div class="row my-5">
        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 mb-md-0 mb-3">
            <div class="bg-green-50 p-6 brdr_rds_1 vendor_dashboard_tag">
            <p class="text-3xl font-bold text-green-600">{{ $activeListings }}</p>
            <p class="text-sm text-green-700">Active Listings</p>
        </div>
        </div>
        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 mb-md-0 mb-3">
            <div class="bg-gray-50 p-6 brdr_rds_1 vendor_dashboard_tag">
            <p class="text-3xl font-bold">{{ $totalViews }}</p>
            <p class="text-sm text-gray-600">Total Views</p>
        </div>
        </div>
        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 mb-md-0 mb-3">
            <div class="bg-yellow-50 p-6 brdr_rds_1 vendor_dashboard_tag">
            <p class="text-3xl font-bold text-yellow-600">{{ $totalReviews }}</p>
            <p class="text-sm text-yellow-700">Total Reviews</p>
        </div>
        </div>
        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 mb-md-0 mb-3">
            <div class="bg-alice-50 p-6 brdr_rds_1 vendor_dashboard_tag">
            <p class="text-3xl font-bold text-yellow-600">42{{-- $totalReviews --}}</p>
            <p class="text-sm text-yellow-700">Times Bookmarked</p>
        </div>
        </div>
    </div>

    {{-- Confirmed Bookings --}}
    <!-- <pre>{{-- print_r($confirmedBookings->toArray(), true) --}}</pre> -->
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold">
            Bookings Calendar
        </div>

        <div class="card-body">
            <div class="row g-3">

                {{-- 1️⃣ FullCalendar --}}
                <div class="col-md-4">
                    <div class="border rounded p-2">
                        <div id="bookingCalendar"></div>
                    </div>
                </div>

                {{-- 2️⃣ Time Slots --}}
                <div class="col-md-4">
                    <div class="border rounded p-3 h-100">
                        <h6 class="fw-semibold mb-3">Booking ID('s)<!--  - Time Slots --></h6>
                        <div id="timeSlots" class="list-group">
                            <div class="text-muted small">Select a date</div>
                        </div>
                    </div>
                </div>

                {{-- 3️⃣ Booking Details --}}
                <div class="col-md-4">
                    <div class="border rounded p-3 h-100">
                        <h6 class="fw-semibold mb-3">Booking Details</h6>
                        <div id="bookingDetails" class="text-muted small">
                            Select a Booking Id
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    
    {{-- Main Content --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Recent Activities --}}
        <div class="bg-white border rounded shadow">
            <div class="p-4 border-b font-semibold">Recent Activities</div>
            <ul class="divide-y">
                @forelse ($recentListings as $listing)
                    <li class="p-4 flex justify-between">
                        <span>
                            Listing <strong class="text-red-500">{{ $listing->custom_service_name }}</strong> was updated
                        </span>
                        <span class="text-sm text-gray-400">
                            {{ $listing->updated_at->diffForHumans() }}
                        </span>
                    </li>
                @empty
                    <li class="p-4 text-gray-500">No recent activity</li>
                @endforelse
            </ul>
        </div>

        {{-- Chart --}}
        <div class="bg-white border rounded-xl shadow p-4">
            <div class="flex justify-between items-center mb-2">
                <p class="font-semibold">Your Listings Views</p>

                <p class="text-sm text-gray-500">
                    {{ $startDate->format('F d, Y') }} - {{ $endDate->format('F d, Y') }}
                </p>
            </div>

            <canvas id="viewsChart" height="160"></canvas>

            <a href="{{ route('vendor.statistics.index') }}"
               class="inline-block mt-3 bg-red-500 text-white text-sm px-4 py-2 rounded-full">
                Check more stats
            </a>
        </div>
    </div>
</div>

{{-- Chart JS --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script>
    new Chart(document.getElementById('viewsChart'), {
        type: 'line',
        data: {
            labels: @json($labels),
            datasets: [{
                data: @json($chartValues),
                borderColor: '#22c55e',
                backgroundColor: 'rgba(34,197,94,0.15)',
                borderWidth: 3,
                tension: 0.45,
                fill: true,
                pointRadius: 5,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#22c55e',
                pointBorderWidth: 2,
            }]
        },
        options: {
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => `Views: ${ctx.parsed.y}`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });
</script>
<script>
    const bookings = @json($confirmedBookings);
    const bookingDates = {};
    //const todayStr = getLocalDateStr();
    bookings.forEach(b => {
        if (!bookingDates[b.start_date]) {
            bookingDates[b.start_date] = [];
        }
        bookingDates[b.start_date].push(b);
    });
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const calendarEl = document.getElementById('bookingCalendar');
    const timeSlotsEl = document.getElementById('timeSlots');
    const detailsEl = document.getElementById('bookingDetails');
    let selectedDate = null;

    function getLocalDateStr(date = new Date()) {
        const d = new Date(date);
        d.setHours(0, 0, 0, 0);
        return d.getFullYear() + '-' +
            String(d.getMonth() + 1).padStart(2, '0') + '-' +
            String(d.getDate()).padStart(2, '0');
    }

    function clearSelectedDate() {
        document
            .querySelectorAll('.fc-selected-date')
            .forEach(el => el.classList.remove('fc-selected-date'));
    }

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 420,

        initialDate: new Date(),

        validRange: {
            start: new Date()
        },

        headerToolbar: {
            left: 'prev,next',
            center: 'title',
            right: ''
        },

        /* dateClick(info) {
            if (!bookingDates[info.dateStr]) return;
            loadSlots(info.dateStr);
        }, */

        /* dateClick(info) {
            const dateStr = getLocalDateStr(info.date);

            if (!bookingDates[dateStr]) return;

            selectedDate = dateStr;      // ✅ stored in local format
            loadSlots(dateStr);
            calendar.render();           // force re-render
            calendar.gotoDate(dateStr); // ✅ forces repaint → green applies
        }, */

        dateClick(info) {
            const dateStr = getLocalDateStr(info.date);

            if (!bookingDates[dateStr]) return;

            selectedDate = dateStr;

            // 🔥 clear previous
            clearSelectedDate();

            // 🔥 mark clicked date manually
            info.dayEl
                .querySelector('.fc-daygrid-day-frame')
                ?.classList.add('fc-selected-date');

            loadSlots(dateStr);
        },

        dayCellDidMount(info) {
            const dateStr = getLocalDateStr(info.date);
            const todayStr = getLocalDateStr();

            const hasBookings = !!bookingDates[dateStr];
            const isPast = dateStr < todayStr;

            // Reset reused cells
            info.el.classList.remove('fc-disabled-date');
            const frame = info.el.querySelector('.fc-daygrid-day-frame');
            if (frame) {
                frame.classList.remove('fc-booked-date', 'fc-selected-date');
                frame.style.cursor = '';
            }

            // Remove old badge
            const oldBadge = info.el.querySelector('.booking-count-badge');
            if (oldBadge) oldBadge.remove();

            // Disable past or empty dates
            if (isPast || !hasBookings) {
                info.el.classList.add('fc-disabled-date');
                return;
            }

            // Booked date (blue)
            if (frame) {
                frame.classList.add('fc-booked-date');
                frame.style.cursor = 'pointer';
            }

            // ✅ Selected date (light green)
            if (selectedDate === dateStr && frame) {
                frame.classList.add('fc-selected-date');
            }

            // Badge count
            const dayNumber = info.el.querySelector('.fc-daygrid-day-number');
            if (dayNumber) {
                const badge = document.createElement('span');
                badge.className = 'booking-count-badge';
                badge.textContent = bookingDates[dateStr].length;
                dayNumber.appendChild(badge);
            }
        }
    });

    calendar.render();

    //const todayStr = new Date().toISOString().split('T')[0];

    /* const upcomingDates = Object.keys(bookingDates)
        .filter(d => d >= todayStr)
        .sort(); */
    
    const upcomingDates = Object.keys(bookingDates)
        .filter(d => d >= getLocalDateStr())
        .sort((a, b) => new Date(a) - new Date(b));

    if (upcomingDates.length) {
        selectedDate = upcomingDates[0];
        loadSlots(selectedDate);

        // 🔥 wait for DOM, then mark selected
        setTimeout(() => {
            clearSelectedDate();

            const cell = document.querySelector(
                `.fc-daygrid-day[data-date="${selectedDate}"] .fc-daygrid-day-frame`
            );

            if (cell) cell.classList.add('fc-selected-date');
        }, 0);
    }
    
    /* if (upcomingDates.length) {
        selectedDate = upcomingDates[0];   // ✅ ADD THIS
        calendar.gotoDate(selectedDate);
        loadSlots(selectedDate);
        calendar.render();
    } */


    // Load time slots for selected date
    function loadSlots(date) {
        timeSlotsEl.innerHTML = '';
        detailsEl.innerHTML = 'Select a Booking Id';

        const dayBookings = bookings.filter(
            b => b.start_date === date
        );

        if (!dayBookings.length) {
            timeSlotsEl.innerHTML =
                '<div class="text-muted small">No bookings</div>';
            return;
        }

        dayBookings.forEach(b => {
            const btn = document.createElement('button');
            btn.className = 'list-group-item list-group-item-action fw-semibold';
            btn.textContent = `${b.uid}`;//: ${b.start_time} - ${b.end_time}`;

            btn.onclick = () => {
                // 🔥 remove selection from other slots
                document.querySelectorAll('#timeSlots .list-group-item')
                    .forEach(el => el.classList.remove('slot-selected'));

                // ✅ mark selected
                btn.classList.add('slot-selected');

                showDetails(b);
            };

            timeSlotsEl.appendChild(btn);
        });
    }

    function uppercasefirst(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }

    // Show booking details
    function showDetails(b) {
        detailsEl.innerHTML = `
            <div class="mb-2">
                <strong>Customer</strong><br>
                ${b.customer?.name ?? 'N/A'}<br>
                ${b.customer?.email ?? 'N/A'}<br>
                ${b.customer?.phone ?? 'N/A'}
            </div>

            <hr>

            <div>
                <strong>Event</strong><br>
                ${b.title}<br>
                ${uppercasefirst(b.session_type)} Session<br>
                ${b.start_date}<br>
                ${b.start_time} - ${b.end_time}<br>
                <b>Address: </b>${b.event_address_line1} ${b.event_address_line2} ${b.event_area} 
                                ${b.event_city} ${b.event_state}<br>
                                <small>Landmark: ${b.event_landmark}</small>
            </div>
        `;
    }

});
</script>

</x-vendor-layout>