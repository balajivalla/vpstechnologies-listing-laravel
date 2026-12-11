<x-admin-layout>

<div class="container">
    <h2 class="mb-4">Permissions for Role: <strong>{{ $role->name }}</strong></h2>

    <form method="POST" action="{{ route('roles.permissions.update', $role->id) }}">
        @csrf

        @php
            // Fetch all dynamic modules
            $modules = App\Models\PermissionModule::all();
        @endphp

        @foreach($modules as $module)
            <h4 class="mt-4 d-flex align-items-center justify-content-between">

                {{ $module->label }}

                <div class="form-check form-switch">
                    <input class="form-check-input select-all-module border border-primary bg-primary bg-opacity-25"
                        type="checkbox"
                        data-module="{{ Str::slug($module->name) }}">
                    <label class="form-check-label">
                        Select All
                    </label>
                </div>

            </h4>

            <div class="row mb-3">
                @foreach ($module->actions as $action)

                    @php 
                        $perm = "{$action} {$module->name}";
                    @endphp

                    <div class="col-md-4 mb-2">
                        <div class="form-check permission-item {{ Str::slug($module->name) }}">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="permissions[]"
                                   value="{{ $perm }}"
                                   id="{{ Str::slug($perm) }}"
                                   @checked($role->hasPermissionTo($perm)) />

                            <label class="form-check-label" for="{{ Str::slug($perm) }}">
                                {{ ucfirst($perm) }}
                            </label>
                        </div>
                    </div>

                @endforeach
            </div>
        @endforeach

        <button class="btn btn-primary mt-3">Save Permissions</button>
    </form>

</div>
@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {

    // Toggle select all in module
    document.querySelectorAll('.select-all-module').forEach(toggle => {
        toggle.addEventListener('change', function () {

            let moduleClass = this.dataset.module;

            let checkboxes = document.querySelectorAll('.permission-item.' + moduleClass + ' input[type="checkbox"]');

            checkboxes.forEach(cb => cb.checked = this.checked);
        });
    });

});
</script>
@endpush

</x-admin-layout>