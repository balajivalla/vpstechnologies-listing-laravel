<x-admin-layout>

<div class="container">
    <h2 class="mb-4">Create Role</h2>

    <form method="POST" action="{{ route('roles.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Role Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Guard Name</label>
            <select name="guard_name" class="form-select">
                <option value="web">web</option>
                <option value="api">api</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Parent Role (optional)</label>
            <select name="parent_role_id" class="form-select">
                <option value="">None</option>
                @foreach ($roles as $r)
                    <option value="{{ $r->id }}">{{ $r->name }}</option>
                @endforeach
            </select>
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

        <button class="btn btn-primary">Create Role</button>
    </form>

</div>
<script>
$('#state').on('change', function () {
    let stateID = $(this).val();

    $('#city').html('<option value="">Loading...</option>');
    $('#mandal').html('<option value="">Select City first</option>');

    if (stateID) {
        $.get('/get-cities/' + stateID, function (data) {
            let options = '<option value="">Select City/District</option>';
            data.forEach(city => {
                options += `<option value="${city.id}">${city.name}</option>`;
            });
            $('#city').html(options);
        });
    }
});

$('#city').on('change', function () {
    let cityID = $(this).val();

    $('#mandal').html('<option value="">Loading...</option>');

    if (cityID) {
        $.get('/get-mandals/' + cityID, function (data) {
            let options = '<option value="">Select Mandal/Zone</option>';
            data.forEach(mandal => {
                options += `<option value="${mandal.id}">${mandal.name}</option>`;
            });
            $('#mandal').html(options);
        });
    }
});
</script>
</x-admin-layout>