<x-vendor-layout>
    <h2>Opening Hours</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('vendor.opening-hours.store') }}" method="POST">
        @csrf
        <label>Day:</label>
        <select name="day_of_week">
            @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                <option value="{{ $day }}">{{ $day }}</option>
            @endforeach
        </select>

        <div id="intervals-container">
            <div class="interval">
                <input type="time" name="intervals[0][open_time]" placeholder="Open">
                <input type="time" name="intervals[0][close_time]" placeholder="Close">
                <label>
                    <input type="checkbox" name="intervals[0][is_closed]"> Closed
                </label><br>
                <button type="button" class="remove-interval">Remove</button>
            </div>
        </div>

        <button type="button" id="add-interval">Add Interval</button><br>
        <button type="submit">Save</button>
    </form>

    <div class="max-w-6xl mx-auto mt-8">
        <h2 class="text-2xl font-bold mb-6">Weekly Opening Hours Calendar</h2>

        <table class="w-full border border-gray-300 table-auto">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-2">Day</th>
                    <th class="border p-2">Date</th>
                    <th class="border p-2">Intervals</th>
                </tr>
            </thead>
            <tbody>
                @foreach($days as $day => $date)
                    <tr>
                        <td class="border p-2 font-semibold">{{ $day }}</td>
                        <td class="border p-2">{{ $date }}</td>
                        <td class="border p-2">
                            @if(isset($openingHours_calendar[$day]) && $openingHours_calendar[$day]->count())
                                <ul>
                                    @foreach($openingHours_calendar[$day] as $interval)
                                        <li>
                                            @if($interval->is_closed)
                                                <span class="text-red-600 font-semibold">Closed</span>
                                            @else
                                                <span class="text-green-700">
                                                    {{ $interval->open_time }} - {{ $interval->close_time }}
                                                </span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="text-gray-500">No intervals set</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script>
        let index = 1;
        document.getElementById('add-interval').addEventListener('click', function(){
            let container = document.getElementById('intervals-container');
            let div = document.createElement('div');
            div.classList.add('interval');
            div.innerHTML = `
                <input type="time" name="intervals[${index}][open_time]" placeholder="Open">
                <input type="time" name="intervals[${index}][close_time]" placeholder="Close">
                <label><input type="checkbox" name="intervals[${index}][is_closed]"> Closed</label>
                <button type="button" class="remove-interval">Remove</button>
            `;
            container.appendChild(div);
            index++;
        });

        document.addEventListener('click', function(e){
            if(e.target && e.target.classList.contains('remove-interval')){
                e.target.parentElement.remove();
            }
        });
    </script>
</x-vendor-layout>