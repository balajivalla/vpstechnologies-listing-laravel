<x-admin-layout>

<h2>Permission Modules</h2>

<form method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Module Label</label>
        <input type="text" name="label" class="form-control" placeholder="Listings / Payments" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Module Name (used in permissions)</label>
        <input type="text" name="name" class="form-control" placeholder="listings / payments" required>
    </div>

    <label class="form-label">Actions</label>
    <div class="row">
        @foreach(['view','create','edit','delete','approve','reject','archive'] as $action)
            <div class="col-4">
                <div class="form-check">
                    <input type="checkbox" name="actions[]" value="{{ $action }}" class="form-check-input">
                    <label class="form-check-label">{{ ucfirst($action) }}</label>
                </div>
            </div>
        @endforeach
    </div>

    <button class="btn btn-primary mt-3">Add Module</button>
</form>

<hr>

<h3>Existing Modules</h3>
<ul class="list-group">
@foreach($modules as $m)
    <li class="list-group-item">
        <strong>{{ $m->label }}</strong>
        <br>
        Permissions:
        {{ implode(', ', array_map(fn($a) => "$a {$m->name}", $m->actions)) }}
    </li>
@endforeach
</ul>

</x-admin-layout>