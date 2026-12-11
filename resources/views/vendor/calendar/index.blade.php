<x-vendor-layout>
  <x-slot name="header"><h2>Calendar</h2></x-slot>

  <div class="p-4">
    <div id="calendar"></div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="eventModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header"><h5 id="evTitle"></h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <p><strong>Date:</strong> <span id="evDate"></span></p>
          <p><strong>Time:</strong> <span id="evTime"></span></p>
          <p><strong>Status:</strong> <span id="evStatus"></span></p>
        </div>
        <div class="modal-footer">
          <button id="approveBtn" class="btn btn-success">Approve</button>
          <button id="declineBtn" class="btn btn-danger">Decline</button>
          <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  @push('scripts')
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css" rel="stylesheet"/>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      var calendarEl = document.getElementById('calendar');
      var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: { left:'prev,next today', center:'title', right:'dayGridMonth,timeGridWeek' },
        events: '{{ route("vendor.calendar.events") }}',
        eventClick: function(info) {
          const ev = info.event;
          let id = ev.id;
          document.getElementById('evTitle').innerText = ev.title;
          document.getElementById('evDate').innerText = ev.start.toLocaleDateString();
          document.getElementById('evTime').innerText = ev.start.toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'}) + ' - ' + ev.end.toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'});
          document.getElementById('evStatus').innerText = ev.extendedProps.status;
          // store id on buttons
          document.getElementById('approveBtn').dataset.id = id;
          document.getElementById('declineBtn').dataset.id = id;
          new bootstrap.Modal(document.getElementById('eventModal')).show();
        }
      });
      calendar.render();

      // approve/decline actions
      document.getElementById('approveBtn').addEventListener('click', function(){
        let id = this.dataset.id;
        fetch(`/vendor/appointments/${id}/approve`, {method:'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}})
          .then(r=>r.json()).then(j=>{ if (j.ok) location.reload(); });
      });
      document.getElementById('declineBtn').addEventListener('click', function(){
        let id = this.dataset.id;
        fetch(`/vendor/appointments/${id}/decline`, {method:'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}})
          .then(r=>r.json()).then(j=>{ if (j.ok) location.reload(); });
      });

    });
  </script>
  
</x-vendor-layout>