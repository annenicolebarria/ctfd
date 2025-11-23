<div>
    <!-- Modal Add User-->
    <div wire:ignore.self class="modal fade" id="addUser" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLongTitle" aria-hidden="true" data-keyboard="false">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="exampleModalLongTitle">Add User</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        @csrf
                        <div class="form-group mb-3">
                            <label for="profile_image">Profile Image (Optional):</label>
                            <input type="file" accept="image/*" class="form-control"
                                id="create_profile_image" wire:model="profile_image">
                            <div wire:target='profile_image' class="mt-2" wire:loading>
                                <div class="spinner-border spinner-border-sm"></div> Uploading...
                            </div>
                            @if ($profile_image)
                                <div class="mt-2">
                                    <img src="{{ $profile_image->temporaryUrl() }}" style="width: 100px; height: 100px;"
                                        class="mt-1 rounded" alt="Preview">
                                    <br>
                                    <button type="button" wire:click='removeImage' class="btn btn-danger btn-sm mt-1">
                                        <i class="fa-solid fa-trash"></i> Remove
                                    </button>
                                    <br>
                                    <small class="text-success">
                                        <i class="fa-solid fa-check"></i> File uploaded successfully!
                                    </small>
                                </div>
                            @endif
                            @error('profile_image')
                                <div class="alert alert-danger mt-2">
                                    <strong>Error:</strong> {{ $message }}
                                </div>
                            @enderror
                            <small class="form-text text-muted">Accepted formats: JPG, JPEG, PNG, GIF (Max: 10MB)</small>
                        </div>
                        <div class="form-row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="name">Name:</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Name"
                                        wire:model.live="name">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="address">Address:</label>
                                    <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" placeholder="Address"
                                        wire:model.live="address">
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="password">Password:</label>
                                    <input type="password" id="password" placeholder="Password" name="password"
                                        wire:model.live="password" class="form-control @error('password') is-invalid @enderror">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="password_confirmation">Confirm Password:</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                        wire:model.live="password_confirmation" placeholder="Confirm Password"
                                        class="form-control @error('password_confirmation') is-invalid @enderror">
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <label for="email">Email:</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" id="email"
                                wire:model.live="email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="username">Username:</label>
                            <input type="text" class="form-control @error('username') is-invalid @enderror" placeholder="Username" id="username"
                                wire:model.live="username">
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="phone_number">Phone Number:</label>
                                    <input type="text" class="form-control @error('phone_number') is-invalid @enderror" id="phone_number"
                                        placeholder="Phone Number (09-xxxxxxxxx)" wire:model.live="phone_number">
                                    @error('phone_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="gender">Gender:</label>
                                    <select class="form-select @error('gender') is-invalid @enderror" id="gender" wire:model.live="gender">
                                        <option value="" selected hidden>Select Gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                    @error('gender')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <label for="role_id">Access Level (Role):</label>
                            <select class="form-select @error('role_id') is-invalid @enderror" id="role_id" wire:model.live="role_id">
                                <option value="" selected hidden>Select Access Level</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
                                @endforeach
                            </select>
                            @error('role_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                <i class="fa-solid fa-info-circle"></i> 
                                <strong>Admin:</strong> Full system access | 
                                <strong>Staff:</strong> Limited admin access | 
                                <strong>User:</strong> Customer access
                            </small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" wire:loading.attr="disabled" wire:target='addUser,profile_image' type="button" class="btn btn-primary" wire:click="addUser">
                        <div wire:loading class="spinner-border spinner-border-sm" wire:target='addUser'></div>&nbsp; <i class="fa-solid fa-plus" wire:loading.remove wire:target='addUser'></i> <span wire:loading.remove wire:target='addUser'>Add User</span> <span wire:loading wire:target='addUser'>Adding...</span>
                    </button>
                    <button type="button" class="btn btn-outline-warning" wire:click="resetInputs" wire:loading.attr='disabled' wire:target='resetInputs'><span wire:target='resetInputs' wire:loading.remove><i class="fa-solid fa-rotate"></i> Reset Inputs</span><span wire:target='resetInputs' wire:loading><span class="spinner-border spinner-border-sm"></span> Resetting..</span></button>
                    <button type="button" class="btn btn-secondary" id="closeModalAdd" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:navigated', function() {
            console.log('Livewire navigated - setting up modal events');
            
            // Check if modal exists
            const addModal = document.getElementById('addUser');
            console.log('Add User modal found:', addModal);
            
            // Listen for open modal event
            Livewire.on('openAddUserModal', function() {
                console.log('Opening Add User modal via Livewire event');
                const modal = new bootstrap.Modal(addModal);
                modal.show();
            });
            
            // Handle modal open events
            $('#addUser').on('show.bs.modal', function() {
                console.log('Add User modal opening');
                // Clear validation errors when modal opens
                Livewire.dispatch('resetInputs');
            });
            
            // Handle modal close events
            $('#addUser').on('hidden.bs.modal', function() {
                Livewire.dispatch('resetInputs');
            });
            
            // Handle closeModal event
            Livewire.on('closeModal', function() {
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
            });
            
            // Handle file upload success
            Livewire.on('fileUploaded', function(event) {
                console.log('File uploaded:', event.message);
                // You can add a toast notification here if needed
            });
        });
    </script>
</div>