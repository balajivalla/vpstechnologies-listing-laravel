<x-admin-layout>
    <style>
    .invalid-move {
        border: 2px solid #ff0000 !important;
        border-radius: 5px;
        background: rgba(255, 0, 0, 0.1);
        transition: all 0.4s ease;
    }
    </style>
    <div class="container">
        <h1>Roles & Hierarchy</h1>

        <div class="mb-4">
            <a href="{{ route('roles.create') }}" class="btn btn-primary">Create Role</a>
        </div>

        <div id="roles-tree">
            <ul id="root-list" class="role-list">
                @php
                    // Build easy map of parents -> children
                    $allRoles = \App\Models\Role::all();
                    $childrenMap = \Illuminate\Support\Facades\DB::table('role_hierarchy')
                                    ->get()
                                    ->groupBy('parent_role_id');

                    // Root roles = roles WITHOUT parent entry in role_hierarchy table
                    $rootRoles = $allRoles->filter(function($r) {
                        return ! \Illuminate\Support\Facades\DB::table('role_hierarchy')
                            ->where('role_id', $r->id)
                            ->exists();
                    });
                @endphp

                @foreach ($rootRoles as $r)
                    @include('admin.roles.partials.node', ['role' => $r, 'allRoles' => $allRoles])
                @endforeach
            </ul>
        </div>

        <div class="mt-4">
            <button id="save-tree" class="btn btn-success">Save Tree Order</button>
        </div>

    </div>

    <!-- Set Parent Modal -->
    <div class="modal fade" id="setParentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Choose Parent Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" id="set-parent-role-id">

                    <div class="mb-3">
                        <label class="form-label">Select Parent</label>
                        <select id="set-parent-select" class="form-select">
                            <option value="">No Parent</option>
                            @foreach (\App\Models\Role::all() as $r)
                                <option value="{{ $r->id }}">{{ $r->name }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary" id="submit-set-parent">Save</button>
                </div>

            </div>
        </div>
    </div>

    @push('scripts')
        <!-- SortableJS CDN -->
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
        

        <script>
            window.roleDescendants = @json(
                \App\Models\Role::all()->mapWithKeys(function($role){
                    return [
                        $role->id => $role->getAllChildren()->pluck('id')->toArray()
                    ];
                })
            );
        </script>

        <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Enable Sortable
            function makeSortable(el) {
                new Sortable(el, {
                    group: {
                        name: 'roles',
                        pull: true,
                        put: function (to, from, draggedEl) {

                            // dragged role id
                            const draggedRoleId = draggedEl.dataset.id;

                            // target parent role id (UL > LI)
                            const targetLi = to.el.closest('li');
                            const targetParentId = targetLi ? targetLi.dataset.id : null;

                            // If parent is itself → invalid
                            if (targetParentId == draggedRoleId) {
                                highlightError(targetLi);
                                return false;
                            }

                            // If target is descendant → invalid
                            if (window.roleDescendants[draggedRoleId]?.includes(parseInt(targetParentId))) {
                                highlightError(targetLi);
                                return false;
                            }

                            return true; // allowed
                        }
                    },

                    animation: 150,
                    fallbackOnBody: true,
                    swapThreshold: 0.65,
                });

                el.querySelectorAll('ul').forEach(u => makeSortable(u));
            }

            makeSortable(document.getElementById('root-list'));

            // SAVE TREE ORDER
            document.getElementById('save-tree').addEventListener('click', function () {
                const items = [];

                document.querySelectorAll('.role-item').forEach(el => {
                    const id = el.dataset.id;
                    const parentLi = el.closest('ul').closest('li');
                    let parentId = null;

                    if (parentLi && parentLi.dataset.id) {
                        parentId = parentLi.dataset.id;
                    }

                    items.push({
                        id: parseInt(id),
                        parent_id: parentId ? parseInt(parentId) : null
                    });
                });

                fetch("{{ route('roles.ajax.reorder') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ items })
                })
                .then(r => r.json())
                .then(response => {
                    // 🔥 Handle circular hierarchy / invalid parent errors
                    if (response.error) {
                        alert(response.error);
                        return;
                    }

                    if (response.ok) {
                        alert('Saved!');
                        location.reload();
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Failed to save');
                });
            });

            // SET PARENT
            document.querySelectorAll('.btn-set-parent').forEach(btn => {
                btn.addEventListener('click', function () {

                    const roleId = this.dataset.role;

                    // Set in hidden input
                    document.getElementById('set-parent-role-id').value = roleId;

                    // Remove the current role from the list (cannot be its own parent)
                    let select = document.getElementById('set-parent-select');
                    [...select.options].forEach(opt => {
                        const optRoleId = parseInt(opt.value);

                        // Reset first
                        opt.disabled = false;

                        // 1. Cannot select itself
                        if (optRoleId === parseInt(roleId)) {
                            opt.disabled = true;
                        }

                        // 2. Cannot select any descendant
                        if (window.roleDescendants[roleId]?.includes(optRoleId)) {
                            opt.disabled = true;
                        }
                    });

                    // Open modal
                    let modal = new bootstrap.Modal(document.getElementById('setParentModal'));
                    modal.show();
                });
            });

            // Save new parent
            document.getElementById('submit-set-parent').addEventListener('click', function () {

                const roleId = parseInt(document.getElementById('set-parent-role-id').value);
                const parentId = document.getElementById('set-parent-select').value || null;

                fetch("{{ route('roles.ajax.setParent') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type':'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        role_id: roleId,
                        parent_id: parentId ? parseInt(parentId) : null
                    })
                })
                .then(r => r.json())
                .then(response => {

                    // 🔥 Handle circular hierarchy and invalid parent errors
                    if (response.error) {
                        alert(response.error);
                        return;
                    }

                    location.reload();
                });
            });
            
            // REMOVE PARENT
            document.querySelectorAll('.btn-remove-parent').forEach(btn => {
                btn.addEventListener('click', function () {
                    if (!confirm('Remove parent?')) return;

                    const roleId = this.dataset.role;

                    fetch("{{ route('roles.ajax.removeParent') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type':'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ role_id: parseInt(roleId) })
                    })
                    .then(r => r.json())
                    .then(() => location.reload());
                });
            });

        });

        function highlightError(element) {
            if (!element) return;

            element.classList.add("invalid-move");

            setTimeout(() => {
                element.classList.remove("invalid-move");
            }, 800);
        }
        </script>
    @endpush

</x-admin-layout>