<div>
    <div class="container">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="bg-dark">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($feedbacks as $feedback)
                            <tr>
                                <td>
                                    @if ($feedback->hide_name)
                                        <span class="text-muted"><i class="fas fa-eye-slash"></i> Hidden</span>
                                    @else
                                        {{ $feedback->name }}
                                    @endif
                                </td>
                                <td>
                                    @if ($feedback->hide_email)
                                        <span class="text-muted"><i class="fas fa-eye-slash"></i> Hidden</span>
                                    @else
                                        {{ $feedback->email }}
                                    @endif
                                </td>
                                <td>{{ $feedback->message }}</td>
                                <td>
                                    @if ($feedback->is_published)
                                    <span class="badge badge-success">Is Published</span>
                                    @else
                                    <span class="badge badge-warning">Not Published</span>
                                    @endif
                                </td>
                                <td>{{ $feedback->created_at->format('F j, Y g:i A') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        @if ($feedback->is_published)
                                        <button type="button" class="btn btn-sm btn-secondary"
                                            onclick="handlePublish({{ $feedback->id }})">
                                            <i class="fas fa-times-circle"></i> Unpublish
                                        </button>
                                        @else
                                        <button type="button" class="btn btn-sm btn-primary"
                                            onclick="handlePublish({{ $feedback->id }})">
                                            <i class="fas fa-check-circle"></i> Publish
                                        </button>
                                        @endif
                                        
                                        <button type="button" class="btn btn-sm {{ $feedback->hide_name ? 'btn-warning' : 'btn-info' }}"
                                            onclick="toggleHideName({{ $feedback->id }})">
                                            <i class="fas {{ $feedback->hide_name ? 'fa-eye' : 'fa-eye-slash' }}"></i> 
                                            {{ $feedback->hide_name ? 'Show' : 'Hide' }} Name
                                        </button>
                                        
                                        <button type="button" class="btn btn-sm {{ $feedback->hide_email ? 'btn-warning' : 'btn-info' }}"
                                            onclick="toggleHideEmail({{ $feedback->id }})">
                                            <i class="fas {{ $feedback->hide_email ? 'fa-eye' : 'fa-eye-slash' }}"></i> 
                                            {{ $feedback->hide_email ? 'Show' : 'Hide' }} Email
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty

                            <tr>
                                <td colspan="6" class="text-center">No feedbacks yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $feedbacks->links() }}
                </div>
            </div>
        </div>
    </div>

    <script>
        function handlePublish(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, do it!'
            }).then((result) => {
                if(result.isConfirmed) {
                    Livewire.dispatch('publishCall', { id });
                }
            })
        }

        function toggleHideName(id) {
            Swal.fire({
                title: 'Toggle Name Visibility',
                text: "Do you want to change the name visibility?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, toggle it!'
            }).then((result) => {
                if(result.isConfirmed) {
                    Livewire.dispatch('toggleHideName', { id });
                }
            })
        }

        function toggleHideEmail(id) {
            Swal.fire({
                title: 'Toggle Email Visibility',
                text: "Do you want to change the email visibility?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, toggle it!'
            }).then((result) => {
                if(result.isConfirmed) {
                    Livewire.dispatch('toggleHideEmail', { id });
                }
            })
        }
    </script>

    <script>
        document.addEventListener('livewire:navigated', function() {
            Livewire.on('alert', (e) => {
                const { title, message, type } = e.alerts;
                Swal.fire({
                    title: title,
                    icon: type,
                    text: message,
                    showCloseButton: true,
                    showCancelButton: true,
                    cancelButtonText: 'Okay',
                    showConfirmButton: false
                });
            });
        });
    </script>
</div>
