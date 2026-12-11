<li class="role-node" data-id="{{ $role->id }}">
    <div class="role-row d-flex align-items-center gap-2 py-1">

        <!-- Drag handle -->
        <span class="drag-handle" style="cursor: grab;">☰</span>

        <!-- Role Item -->
        <div class="role-item" data-id="{{ $role->id }}">
            <strong>{{ $role->name }}</strong>
            <small class="text-muted">({{ $role->guard_name }})</small>

            @php
                $parentId = DB::table('role_hierarchy')
                    ->where('role_id', $role->id)
                    ->value('parent_role_id');

                $parentName = $parentId ? App\Models\Role::find($parentId)->name : null;
            @endphp

            <div class="text-secondary small">
                Parent: <span class="fw-bold">
                    {{ $parentName ?? 'No Parent' }}
                </span>
            </div>
        </div>

        <!-- Actions -->
        <div class="ms-auto d-flex gap-1">

            <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-sm btn-outline-primary">
                Edit
            </a>

            <a href="{{ route('roles.permissions', $role->id) }}" class="btn btn-sm btn-outline-secondary">
                Permissions
            </a>

            <button type="button"
                    data-role="{{ $role->id }}"
                    class="btn btn-sm btn-outline-info btn-set-parent">
                Set Parent
            </button>

            <button type="button"
                    data-role="{{ $role->id }}"
                    class="btn btn-sm btn-outline-warning btn-remove-parent">
                Remove Parent
            </button>

            <form action="{{ route('roles.destroy', $role->id) }}"
                  method="POST" class="d-inline">
                @csrf
                <button class="btn btn-sm btn-outline-danger"
                        onclick="return confirm('Delete this role?')">
                    Delete
                </button>
            </form>

        </div>
    </div>

    @php
        $childIds = DB::table('role_hierarchy')
            ->where('parent_role_id', $role->id)
            ->pluck('role_id')
            ->toArray();

        $children = App\Models\Role::whereIn('id', $childIds)->get();
    @endphp

    @if ($children->count())
        <ul>
            @foreach ($children as $child)
                @include('admin.roles.partials.node', ['role' => $child])
            @endforeach
        </ul>
    @endif
</li>