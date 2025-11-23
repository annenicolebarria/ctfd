<div>
    @include('livewire.admin.users.delete')
    @include('livewire.admin.users.edit')
    @livewire('admin.users.create')
    @include('livewire.admin.users.view')
    <div class="card card-primary card-outline card-outline-tabs" id="user-table">
        <div class="card-body">
            <div class="col-sm-12">
                <label>Show:</label>
                <select wire:model.live="perPage" class="perPageSelect">
                    <option>5</option>
                    <option>10</option>
                    <option>15</option>
                    <option>20</option>
                    <option>25</option>
                    <option>50</option>
                    <option>100</option>
                </select>
                <label>Entries</label>
                <button class="btn btn-primary mb-3 me-2 float-end" wire:click="openAddUserModal">
                    <i class="fa-solid fa-user-plus"></i> Add User
                </button>
                <input type="search" class="form-control mb-3 mx-2 float-end" style="width: 198px;" placeholder="Search"
                    wire:model.live="search">
            </div>
            <div class="table-responsive" style="max-height: 500px;">
                <table class="table table-bordered" style="overflow: none;">
                    <thead>
                        <tr class="bg-dark bg-light" style="text-transform: uppercase;">
                            <th>
                                Profile Picture
                            </th>
                            <th wire:click="sortItemBy('name')" style="cursor: pointer;">
                                @if ($sortBy === 'name')
                                    @if ($sortDirection === 'asc')
                                        <i class="fa-light fa-sort-alpha-up"></i>
                                    @else
                                        <i class="fa-light fa-arrow-down-z-a"></i>
                                    @endif
                                @else
                                    <i class="fa-thin fa-sort"></i>
                                @endif
                                Name
                            </th>
                            <th wire:click="sortItemBy('email')" style="cursor: pointer;">
                                @if ($sortBy === 'email')
                                    @if ($sortDirection === 'asc')
                                        <i class="fa-light fa-sort-alpha-up"></i>
                                    @else
                                        <i class="fa-light fa-arrow-down-z-a"></i>
                                    @endif
                                @else
                                    <i class="fa-thin fa-sort"></i>
                                @endif
                                Email
                            </th>
                            <th wire:click="sortItemBy('gender')" style="cursor: pointer;">
                                @if ($sortBy === 'gender')
                                    @if ($sortDirection === 'asc')
                                        <i class="fa-light fa-sort-alpha-up"></i>
                                    @else
                                        <i class="fa-light fa-arrow-down-z-a"></i>
                                    @endif
                                @else
                                    <i class="fa-thin fa-sort"></i>
                                @endif
                                Gender
                            </th>
                            <th>
                                Role
                            </th>
                            <th wire:click="sortItemBy('created_at')" style="cursor: pointer;">
                                @if ($sortBy === 'created_at')
                                    @if ($sortDirection === 'asc')
                                        <i class="fa-light fa-sort-alpha-up"></i>
                                    @else
                                        <i class="fa-light fa-arrow-down-z-a"></i>
                                    @endif
                                @else
                                    <i class="fa-thin fa-sort"></i>
                                @endif
                                Account Created
                            </th>
                            <th>
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr key="{{ $user->id }}">
                                <td>
                                    @php
                                        $imageUrl = null;
                                        if ($user->profile_image && Storage::exists($user->profile_image)) {
                                            $imageUrl = Storage::url($user->profile_image);
                                        } else {
                                            $imageUrl = 'https://cdn-icons-png.flaticon.com/512/2919/2919906.png';
                                        }
                                    @endphp
                                    <img src="{{ $imageUrl }}"
                                        style="height: 50px; width: 60px; border-radius: 5px; object-fit: cover;"
                                        alt="{{ $user->name }}"
                                        onerror="this.src='https://cdn-icons-png.flaticon.com/512/2919/2919906.png'">
                                </td>
                                <td>
                                    {{ $user->name }}
                                </td>
                                <td>
                                    {{ $user->email }}
                                </td>
                                <td>
                                    {{ $user->gender }}
                                </td>
                                @if ($user->isAdmin())
                                    <td><span class="badge badge-info">ADMIN</span></td>
                                @else
                                    <td><span class="badge badge-warning">USER</span></td>
                                @endif
                                <td>
                                    {{ $user->created_at->diffForHumans() }}
                                </td>
                                <td>
                                    <div class="dropdown dropup">
                                        <span class="badge badge-pill badge-primary py-2"
                                            id="dropdownMenuButton{{ $user->id }}" data-bs-toggle="dropdown"
                                            aria-haspopup="true" aria-expanded="false">
                                            <i style="font-size: 18px; cursor: pointer;"
                                                class="fas fa-ellipsis-v fa-fw rounded-circle"></i>
                                        </span>
                                        <div class="dropdown-menu text-center p-2"
                                            aria-labelledby="dropdownMenuButton{{ $user->id }}">

                                            <a href="#" class="btn btn-warning mt-1 form-control" data-bs-toggle="modal"
                                                data-bs-target="#viewUser" wire:click="view({{ $user->id }})"><i
                                                    class="fa-solid fa-eye"></i> View</a>
                                            <a href="#" class="btn btn-primary mt-1 form-control" data-bs-toggle="modal"
                                                data-bs-target="#updateUser" wire:click="edit({{ $user->id }})"><i
                                                    class="fa-light fa-pen-to-square"></i> Edit User</a>
                                            <a href="#" class="btn btn-danger mt-1 form-control" data-bs-toggle="modal"
                                                data-bs-target="#deleteUser" wire:click="delete({{ $user->id }})"><i
                                                    class="fa-solid fa-trash"></i> Remove</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>

                        @endforeach
                        @if (!empty($search) && $users->count() === 0)
                            <td colspan="7" class="text-center">
                                <h6>"{{ $search }}" not found.</h6>
                            </td>
                        @elseif($users->count() === 0)
                            <td colspan="7" class="text-center">
                                <h6>No data found.</h6>
                            </td>
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    Showing {{ $users->firstItem() ?? 0 }} to {{ $users->lastItem() ?? 0 }} of {{ $users->total() }}
                    entries
                </div>
                <div>
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Keep vertical/horizontal scroll */
        .table-responsive {
            max-height: 500px;
            overflow-y: auto !important;
            overflow-x: auto !important;
        }

        /* Make sure the menu renders above table content */
        .dropdown-menu {
            z-index: 1080 !important;
        }

        .role-name {
            text-transform: uppercase;
        }

        .perPageSelect {
            font-family: Arial, sans-serif;
            border: 1px solid #ccc;
            color: #333;
            width: 70px;
            padding: 10px;
            border-radius: 5px;
        }

        .perPageSelect:focus {
            outline: none;
        }

        select .role-name {
            text-transform: capitalize !important;
        }

        /* Pagination Styles */
        .pagination {
            margin: 0;
        }

        .pagination .page-link {
            color: #007bff;
            border: 1px solid #dee2e6;
            padding: 0.5rem 0.75rem;
            margin-left: -1px;
            line-height: 1.25;
            background-color: #fff;
        }

        .pagination .page-link:hover {
            color: #0056b3;
            background-color: #e9ecef;
            border-color: #dee2e6;
        }

        .pagination .page-item.active .page-link {
            background-color: #007bff;
            border-color: #007bff;
            color: #fff;
        }

        .pagination .page-item.disabled .page-link {
            color: #6c757d;
            background-color: #fff;
            border-color: #dee2e6;
        }
    </style>
    <script>
        function initFloatingDropdowns() {
            const container = document.querySelector('#user-table .table-responsive');

            document.querySelectorAll('#user-table .dropdown').forEach(drop => {
                drop.addEventListener('show.bs.dropdown', () => {
                    const toggle = drop.querySelector('[data-bs-toggle="dropdown"]');
                    const menu = drop.querySelector('.dropdown-menu');

                    // Measure menu (temporarily show offscreen)
                    menu.style.visibility = 'hidden';
                    menu.style.display = 'block';
                    const mw = menu.offsetWidth, mh = menu.offsetHeight;
                    menu.style.display = ''; menu.style.visibility = '';

                    const gap = 10;  // space between button and menu
                    const lift = 6;   // slight upward shift

                    const r = toggle.getBoundingClientRect();

                    // LEFT of the toggle, slightly above center
                    let top = r.top + (r.height / 2) - (mh / 2) - lift;
                    let left = r.left - mw - gap;

                    // Clamp within viewport
                    const margin = 8;
                    top = Math.max(margin, Math.min(window.innerHeight - mh - margin, top));
                    left = Math.max(margin, left);

                    // Float outside the scrollable container
                    menu.style.position = 'fixed';
                    menu.style.top = top + 'px';
                    menu.style.left = left + 'px';
                    menu.style.right = 'auto';
                    menu.style.bottom = 'auto';
                });

                drop.addEventListener('hide.bs.dropdown', () => {
                    const menu = drop.querySelector('.dropdown-menu');
                    // reset styles so Bootstrap can layout normally next time
                    menu.style.position = '';
                    menu.style.top = '';
                    menu.style.left = '';
                    menu.style.right = '';
                    menu.style.bottom = '';
                });
            });

            // Optional: kapag nag-scroll sa table, isara ang bukas na dropdown
            if (container) {
                container.addEventListener('scroll', () => {
                    document.querySelectorAll('#user-table .dropdown.show .dropdown-toggle').forEach(t => {
                        bootstrap.Dropdown.getInstance(t)?.hide();
                    });
                });
            }
        }

        document.addEventListener('DOMContentLoaded', initFloatingDropdowns);
        document.addEventListener('livewire:navigated', initFloatingDropdowns);
    </script>

    <script>
        document.addEventListener('livewire:navigated', function () {
            $('#updateUser').on('hidden.bs.modal', function () {
                Livewire.dispatch('resetInputs');
            });
            $('#addUser').on('hidden.bs.modal', function () {
                // Reset inputs for the Create component
                Livewire.dispatch('resetInputs');
            });
            $('#deleteUser').on('show.bs.modal', function () {
                console.log('Delete User modal opening');
            });
            $('#deleteUser').on('hidden.bs.modal', function () {
                console.log('Delete User modal closing');
                Livewire.dispatch('resetInputs');
            });
            $('#viewUser').on('show.bs.modal', function () {
                console.log('View User modal opening');
            });
            $('#viewUser').on('hidden.bs.modal', function () {
                console.log('View User modal closing');
                Livewire.dispatch('resetInputs');
            });
        });
    </script>

    <script>
        document.addEventListener('livewire:navigated', function () {
            Livewire.on('alert', (event) => {
                const { title, type, message } = event.alerts;

                Swal.fire({
                    confirmButtonColor: '#0000FF',
                    confirmButtonText: 'Close',
                    title: title,
                    icon: type,
                    text: message
                });
            });

            Livewire.on('closeModal', function () {
                // Close add user modal
                const addModal = document.getElementById('addUser');
                if (addModal) {
                    const modal = bootstrap.Modal.getInstance(addModal);
                    if (modal) {
                        modal.hide();
                    } else {
                        const newModal = new bootstrap.Modal(addModal);
                        newModal.hide();
                    }
                }

                // Close update user modal
                const updateModal = document.getElementById('updateUser');
                if (updateModal) {
                    const modal = bootstrap.Modal.getInstance(updateModal);
                    if (modal) {
                        modal.hide();
                    } else {
                        const newModal = new bootstrap.Modal(updateModal);
                        newModal.hide();
                    }
                }

                // Close delete user modal
                const deleteModal = document.getElementById('deleteUser');
                if (deleteModal) {
                    const modal = bootstrap.Modal.getInstance(deleteModal);
                    if (modal) {
                        modal.hide();
                    } else {
                        const newModal = new bootstrap.Modal(deleteModal);
                        newModal.hide();
                    }
                }
            });
        });
    </script>

    <script>
        function verifyUser(id, name, email) {
            Swal.fire({
                title: 'Verifying',
                icon: 'info',
                text: `Are you sure you want to verify ${name}?`,
                showCancelButton: true,
                showConfirmButton: true,
                confirmButtonText: 'Yes, Verify it!',
                confirmButtonColor: '#0000FF',
                showCloseButton: true
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.dispatch('verifyUser', { id })
                }
            });
        }
    </script>

    <script>
        document.addEventListener('livewire:navigated', function () {
            Livewire.on('alert', (event) => {
                const { title, message, type } = event.alerts;

                Swal.fire({
                    title: title,
                    icon: type,
                    text: message,
                    showConfirmButton: false,
                    showCloseButton: true,
                    showCancelButton: true,
                    cancelButtonText: 'Close'
                });
            })
        });
    </script>


</div>