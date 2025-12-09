<!-- Add Role Modal -->
<div class="modal fade" id="addRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-simple modal-dialog-centered modal-add-new-role">
        <div class="modal-content p-3 p-md-5">
            <div class="modal-body">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="text-center mb-4">
                    <h3 class="role-title">Edit Role</h3>
                    <p>Set role permissions</p>
                </div>
                <!-- Add role form -->
                <form id="addRoleForm" class="row g-3">
                    <input type="hidden" name="role_id" id="role_id">
                    <div class="col-12 mb-4">
                        <label class="form-label" for="name">Role Name</label>
                        <input type="text" id="name" name="name" value="" class="form-control"
                            placeholder="Enter a role name" tabindex="-1" />
                    </div>
                    <div class="col-12">
                        <h4>Role Permissions</h4>
                        <!-- Permission table -->
                        <div class="table-responsive">
                            <table class="table table-flush-spacing">
                                <tbody>
                                    <tr>
                                        <td class="text-nowrap fw-medium">Administrator Access <i
                                                class="bx bx-info-circle bx-xs" data-bs-toggle="tooltip"
                                                data-bs-placement="top" title="Allows a full access to the system"></i>
                                        </td>
                                        <td>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="selectAll" />
                                                <label class="form-check-label" for="selectAll">
                                                    Select All
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                    @foreach ($permissions as $title => $permission_section)
                                        <tr>
                                            <td class="text-nowrap fw-medium">{{ 'Manage ' . ucfirst($title) }}</td>
                                            <td>
                                                @foreach ($permission_section as $permission)
                                                    <div class="d-flex">
                                                        <div class="form-check me-3 me-lg-5">
                                                            <input name="permission[]" type="checkbox"
                                                                class="form-check-input permissions"
                                                                id="permission-{{ $permission->id }}"
                                                                value="{{ $permission->id }}">
                                                            <label class="form-check-label"
                                                                for="permission-{{ $permission->id }}">{{ $permission->name }}</label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- Permission table -->
                    </div>
                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                        <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal"
                            aria-label="Close">Cancel</button>
                    </div>
                </form>
                <!--/ Add role form -->
            </div>
        </div>
    </div>
</div>
<!--/ Add Role Modal -->

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let editbtns = document.querySelectorAll('.role-edit-modal');
        let roleInput = document.getElementById('name');

        let allRoles = [
            '{{ \App\Models\User::ADMIN }}',
            '{{ \App\Models\User::DEV_ADMIN }}',
            '{{ \App\Models\User::SELLER }}',
            '{{ \App\Models\User::BUYER }}',
            '{{ \App\Models\User::SUPPORT_MANAGER }}',
            '{{ \App\Models\User::SALES_MANAGER }}'
        ];

        editbtns.forEach(button => {
            button.addEventListener('click', function() {
                currentRoleName = this.getAttribute('data-name');
                if (allRoles.includes(currentRoleName)) {
                    roleInput.setAttribute('disabled', 'disabled');
                } else {
                    roleInput.removeAttribute('disabled');
                }
            });

        });

        addnewrolebtn = document.querySelector('.add-new-role');
        addnewrolebtn.addEventListener('click', function () {
            roleInput.removeAttribute('disabled');
        });

    });


























    {{--  document.addEventListener('DOMContentLoaded', function () {
        const editButtons = document.querySelectorAll('.role-edit-modal');
        const roleInput = document.getElementById('name');
        const roleIdInput = document.getElementById('role_id');

        const restrictedRoles = [
            '{{ \App\Models\User::ADMIN }}',
            '{{ \App\Models\User::DEV_ADMIN }}',
            '{{ \App\Models\User::SELLER }}',
            '{{ \App\Models\User::BUYER }}',
            '{{ \App\Models\User::SUPPORT_MANAGER }}',
            '{{ \App\Models\User::SALES_MANAGER }}'
        ];

        editButtons.forEach(button => {
            button.addEventListener('click', function () {
                const roleName = this.getAttribute('data-name');
                const roleId = this.getAttribute('data-id');

                roleIdInput.value = roleId;
                roleInput.value = roleName;

                if (restrictedRoles.includes(roleName)) {
                    roleInput.setAttribute('disabled', 'disabled');
                } else {
                    roleInput.removeAttribute('disabled');
                }
            });
        });
        addnewrolebtn = document.querySelector('.add-new-role');
        addnewrolebtn.addEventListener('click', function () {
            roleInput.removeAttribute('disabled');
        });
    });  --}}
</script>
