<x-vendor-layout>
    <div class="p-6">
        <h1 class="text-2xl font-semibold mb-4">Statistics</h1>
        <livewire:vendor.listing-analytics />
    </div>
 
    @push('scripts')

 <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" crossorigin="anonymous">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/moment@2/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<script>
let chart;

function drawChart() {
    const el = document.getElementById('chartData');
    if (!el) return;

    const labels = JSON.parse(el.dataset.labels);
    const data   = JSON.parse(el.dataset.values);

    const ctx = document.getElementById('analyticsChart');
    if (!ctx) return;

    if (chart) chart.destroy();

    chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [{
                data,
                borderWidth: 2,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
}

document.addEventListener('livewire:init', () => {
    drawChart();

    Livewire.hook('morph.updated', () => {
        drawChart();
    });

       $('#dateRangeBtn').daterangepicker({
            //parentEl: '#dateRangeWrapper',  
            opens: 'right',
            drops: 'down',
            autoApply: false,
            alwaysShowCalendars: true,

            ranges: {
                'Today': [moment(), moment()],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
            }
        }, function(start, end) {
            Livewire.find(
                document.querySelector('[wire\\:key="analytics"]').getAttribute('wire:id')
            ).set('startDate', start.format('YYYY-MM-DD'));

            Livewire.find(
                document.querySelector('[wire\\:key="analytics"]').getAttribute('wire:id')
            ).set('endDate', end.format('YYYY-MM-DD'));
        });
});
</script>

<style type="text/css">.daterangepicker {
    z-index: 9999 !important;
}</style>
@endpush

</x-vendor-layout>
