<x-admin-layout>

<div class="container">
    <h2 class="mb-4">Edit Role</h2>

    <form method="POST" action="{{ route('roles.update', $role->id) }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Role Name</label>
            <input type="text" name="name" value="{{ $role->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Guard Name</label>
            <select name="guard_name" class="form-select">
                <option value="web" @selected($role->guard_name === 'web')>web</option>
                <option value="api" @selected($role->guard_name === 'api')>api</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Parent Role (optional)</label>
            <select name="parent_role_id" class="form-select">
                <option value="">None</option>
                @foreach ($roles as $r)
                    <option value="{{ $r->id }}"
                        @selected(
                            DB::table('role_hierarchy')->where('role_id', $role->id)->value('parent_role_id') == $r->id
                        )>{{ $r->name }}</option>
                @endforeach
            </select>
        </div>

        @php
            $parentId = DB::table('role_hierarchy')
                ->where('role_id', $role->id)
                ->value('parent_role_id');

            $parentName = $parentId ? App\Models\Role::find($parentId)->name : null;
        @endphp

        <div class="alert alert-info">
            <strong>Current Parent:</strong>
            {{ $parentName ?? 'No Parent' }}
        </div>

        <div class="form-group">
            <label>State <span class="text-danger">*</span></label>
            <select name="state_id" id="state" class="form-control" required>
                <option value="">Select State</option>
                @foreach($states as $state)
                    <option value="{{ $state->id }}">{{ $state->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>City/District <span class="text-danger">*</span></label>
            <select name="city_id" id="city" class="form-control" required>
                <option value="">Select State first</option>
            </select>
        </div>

        <div class="form-group">
            <label>Mandal/Zone</label>
            <select name="mandal_id" id="mandal" class="form-control">
                <option value="">Select City first</option>
            </select>
        </div>

        <button class="btn btn-primary">Update Role</button>
    </form>

</div>
<script>
    let selectedState = "{{ $role->state_id }}";
    let selectedCity = "{{ $role->city_id }}";
    let selectedMandal = "{{ $role->mandal_id }}";

    $('#state').on('change', function () {
        let stateID = $(this).val();

        $('#city').html('<option>Loading...</option>');
        $('#mandal').html('<option>Select City first</option>');

        if (stateID) {
            $.get('/get-cities/' + stateID, function (data) {
                let options = '<option value="">Select City</option>';

                data.forEach(city => {
                    let sel = (city.id == selectedCity) ? 'selected' : '';
                    options += `<option value="${city.id}" ${sel}>${city.name}</option>`;
                });

                $('#city').html(options);

                if (selectedCity) $('#city').trigger('change');
            });
        }
    });

    $('#city').on('change', function () {
        let cityID = $(this).val();
        $('#mandal').html('<option>Loading...</option>');

        if (cityID) {
            $.get('/get-mandals/' + cityID, function (data) {
                let options = '<option value="">Select Mandal</option>';

                data.forEach(mandal => {
                    let sel = (mandal.id == selectedMandal) ? 'selected' : '';
                    options += `<option value="${mandal.id}" ${sel}>${mandal.name}</option>`;
                });

                $('#mandal').html(options);
            });
        }
    });

    // auto-load
    $('#state').val(selectedState).trigger('change');
</script>
</x-admin-layout>