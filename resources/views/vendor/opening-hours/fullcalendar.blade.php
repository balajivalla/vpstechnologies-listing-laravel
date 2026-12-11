<x-vendor-layout>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    {{-- Modal Styles --}}
    <style>
        #statusModal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 50;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.2s ease-in-out;
        }
        .modal-content {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            width: 20rem;
            text-align: center;
            transform: scale(0.95);
            animation: scaleUp 0.2s ease-in-out forwards;
        }
        .btn {
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease-in-out;
        }
        .btn-green { background: #16a34a; color: white; }
        .btn-green:hover { background: #15803d; }
        .btn-red { background: #dc2626; color: white; }
        .btn-red:hover { background: #b91c1c; }
        .btn-gray { background: #9ca3af; color: white; }
        .btn-gray:hover { background: #6b7280; }
    </style>
    <div class="max-w-6xl mx-auto mt-10 px-4">
        <h2 class="text-3xl font-semibold text-gray-800 mb-6">Vendor Opening Hours</h2>
        <div id="calendar" class="bg-white shadow rounded-lg p-4"></div>
    </div>

    {{-- FullCalendar CDN --}}
    
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    

    {{-- Modal --}}
    <div id="statusModal" class="flex hidden">
        <div class="modal-content shadow-xl">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">
                Do you want to mark as! We are...
            </h3>
            <div class="flex justify-center gap-3">
                <button id="btn-opened" class="btn btn-green">Opened</button>
                <button id="btn-closed" class="btn btn-red">Closed</button>
                <button id="btn-cancel" class="btn btn-gray">Cancel</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let calendarEl = document.getElementById('calendar');
            let modal = document.getElementById('statusModal');
            let selectedInfo = null;

            const btnOpened = document.getElementById('btn-opened');
            const btnClosed = document.getElementById('btn-closed');
            const btnCancel = document.getElementById('btn-cancel');

            // Modal controls
            function openModal(info) {
                selectedInfo = info;
                modal.classList.remove('hidden');
                modal.style.display = 'flex';
            }

            function closeModal() {
                modal.classList.add('hidden');
                modal.style.display = 'none';
                selectedInfo = null;
            }

            btnOpened.addEventListener('click', () => createInterval(false));
            btnClosed.addEventListener('click', () => createInterval(true));
            btnCancel.addEventListener('click', closeModal);

            // Create new interval
            function createInterval(is_closed) {
                if (!selectedInfo) return;

                // let open_time = selectedInfo.startStr.slice(11,16);
                // let close_time = selectedInfo.endStr.slice(11,16);
                // let day_of_week = new Date(selectedInfo.start).toLocaleString('en-US', { weekday: 'long' });
                let open_time = selectedInfo.startStr.slice(11,16);
                let close_time = selectedInfo.endStr.slice(11,16);
                let date = selectedInfo.startStr.slice(0,10); // YYYY-MM-DD
                let day_of_week = new Date(selectedInfo.start).toLocaleString('en-US', { weekday: 'long' });

                fetch("{{ route('vendor.opening-hours.storeInterval') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        open_time,
                        close_time,
                        day_of_week,
                        date,
                        is_closed
                    })
                })
                .then(res => res.json())
                .then(data => {
                    // alert("Success: " + data.success);
                    // alert("Message: " + data.message);
                    if (data.success) {
                        Swal.fire({
                            icon: is_closed ? 'error' : 'success',
                            title: is_closed ? 'Marked as Closed' : 'Marked as Open',
                            showConfirmButton: false,
                            timer: 1500
                        });
                        calendar.refetchEvents();
                        location.reload();
                    } else {
                        Swal.fire('Error', data.message || 'Failed to save interval', 'error');
                    }
                })
                .catch(err => Swal.fire('Error', err.message, 'error'))
                .finally(closeModal);
            }

            // Update interval (drag/drop)
            function updateInterval(info) {
                let open_time = info.event.start.toISOString().slice(11,16);
                let close_time = info.event.end.toISOString().slice(11,16);
                let day_of_week = new Date(info.event.start).toLocaleString('en-US', { weekday: 'long' });

                fetch("{{ route('vendor.opening-hours.updateInterval') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        id: info.event.id,
                        open_time,
                        close_time,
                        day_of_week,
                        is_closed: info.event.title === "Closed"
                    })
                })
                .then(res => res.json())
                .then(data => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Interval Updated',
                        showConfirmButton: false,
                        timer: 1000
                    });
                    location.reload();
                    //info.event.remove();
                })
                .catch(err => Swal.fire('Error', err.message, 'error'));
            }

            // Delete interval
            function deleteInterval(info) {
                Swal.fire({
                    title: 'Delete this interval?',
                    text: "This action cannot be undone!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`{{ url('vendor/opening-hours/interval') }}/${info.event.id}`, {
                            method: "DELETE",
                            headers: {
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            Swal.fire('Deleted!', 'Interval removed successfully.', 'success');
                            info.event.remove();
                        });
                    }
                });
            }

            // Initialize FullCalendar
            let calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridWeek',
                slotMinTime: "06:00:00",
                slotMaxTime: "23:00:00",
                selectable: true,
                editable: true,
                height: 'auto',
                nowIndicator: true, // shows current time line
                navLinks: true, // allow clicking day/week names
                selectMirror: true,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'timeGridWeek,timeGridDay'
                },
            
                // ✅ Allow selecting any date range (no restriction)
                validRange: function() {
                    return {
                        start: new Date(), // arbitrary past date
                        end: '2099-12-31'    // arbitrary future date
                    };
                },
            
                events: @json($events),
            
                select: openModal,
                eventDrop: updateInterval,
                eventClick: deleteInterval
            });

            calendar.render();
        });
    </script>
</x-vendor-layout>